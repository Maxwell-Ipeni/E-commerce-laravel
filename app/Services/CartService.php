<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionId;
    protected ?Cart $cart;

    public function __construct(?Request $request = null)
    {
        $this->sessionId = $request?->session()->getId() ?? session()->getId();
        $this->cart = $this->getOrCreateCart();
    }

    public function getCart(): Cart
    {
        return $this->cart;
    }

    public function addProduct(Product $product, int $quantity = 1): array
    {
        if (!$product->is_in_stock || $product->stock_quantity < $quantity) {
            throw new \InvalidArgumentException('Product is out of stock or insufficient quantity.');
        }

        $items = $this->cart->items ?? [];
        $productId = (string) $product->id;

        if (isset($items[$productId])) {
            $newQuantity = $items[$productId]['quantity'] + $quantity;
            
            if ($product->stock_quantity < $newQuantity) {
                throw new \InvalidArgumentException('Insufficient stock for requested quantity.');
            }
            
            $items[$productId]['quantity'] = $newQuantity;
        } else {
            $items[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
                'image' => $product->main_image,
                'slug' => $product->slug,
            ];
        }

        $this->cart->items = $items;
        $this->recalculateTotals();
        $this->cart->save();

        return [
            'success' => true,
            'cart_count' => $this->getItemCount(),
            'message' => 'Product added to cart successfully!'
        ];
    }

    public function updateItem(string $productId, int $quantity): array
    {
        $items = $this->cart->items ?? [];

        if (!isset($items[$productId])) {
            throw new \InvalidArgumentException('Item not found in cart.');
        }

        if ($quantity <= 0) {
            return $this->removeItem($productId);
        }

        $product = Product::find($productId);
        if (!$product || $product->stock_quantity < $quantity) {
            throw new \InvalidArgumentException('Insufficient stock for requested quantity.');
        }

        $items[$productId]['quantity'] = $quantity;
        $items[$productId]['subtotal'] = $product->price * $quantity;

        $this->cart->items = $items;
        $this->recalculateTotals();
        $this->cart->save();

        return [
            'success' => true,
            'cart_count' => $this->getItemCount(),
            'message' => 'Cart updated successfully!'
        ];
    }

    public function removeItem(string $productId): array
    {
        $items = $this->cart->items ?? [];

        if (!isset($items[$productId])) {
            throw new \InvalidArgumentException('Item not found in cart.');
        }

        unset($items[$productId]);

        $this->cart->items = $items;
        $this->recalculateTotals();
        $this->cart->save();

        return [
            'success' => true,
            'cart_count' => $this->getItemCount(),
            'message' => 'Item removed from cart!'
        ];
    }

    public function clear(): void
    {
        $this->cart->items = [];
        $this->recalculateTotals();
        $this->cart->save();
    }

    public function getItemCount(): int
    {
        return collect($this->cart->items ?? [])->sum('quantity');
    }

    public function getSubtotal(): float
    {
        return collect($this->cart->items ?? [])->sum('subtotal');
    }

    public function getShipping(): float
    {
        $subtotal = $this->getSubtotal();
        return $subtotal >= 50 ? 0 : 9.99;
    }

    public function getTax(): float
    {
        return $this->getSubtotal() * 0.08; // 8% tax rate
    }

    public function getTotal(): float
    {
        return $this->getSubtotal() + $this->getShipping() + $this->getTax();
    }

    public function getItems(): Collection
    {
        $items = $this->cart->items ?? [];
        
        return collect($items)->map(function ($item, $productId) {
            $product = Product::find($productId);
            
            return (object) [
                'id' => $productId,
                'product' => $product,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
                'name' => $item['name'],
                'image' => $item['image'] ?? null,
                'slug' => $item['slug'] ?? null,
                'formatted_price' => '$' . number_format($item['price'], 2),
                'formatted_subtotal' => '$' . number_format($item['subtotal'], 2),
            ];
        });
    }

    public function applyCoupon(string $code): array
    {
        // Simple coupon logic - in real app, check against coupons table
        if ($code === 'SAVE10') {
            $this->cart->coupon_code = $code;
            $this->cart->discount = $this->getSubtotal() * 0.1;
        } elseif ($code === 'FREESHIP') {
            $this->cart->coupon_code = $code;
            $this->cart->discount = $this->getShipping();
        } else {
            throw new \InvalidArgumentException('Invalid coupon code.');
        }

        $this->recalculateTotals();
        $this->cart->save();

        return [
            'success' => true,
            'message' => 'Coupon applied successfully!',
            'discount' => $this->cart->discount
        ];
    }

    public function removeCoupon(): void
    {
        $this->cart->coupon_code = null;
        $this->cart->discount = 0;
        $this->recalculateTotals();
        $this->cart->save();
    }

    public function migrateToUser(int $userId): void
    {
        // Check if user already has a cart
        $userCart = Cart::where('user_id', $userId)->first();
        
        if ($userCart && $userCart->id !== $this->cart->id) {
            // Merge carts
            $existingItems = $userCart->items ?? [];
            $newItems = $this->cart->items ?? [];
            
            foreach ($newItems as $productId => $item) {
                if (isset($existingItems[$productId])) {
                    $existingItems[$productId]['quantity'] += $item['quantity'];
                    $existingItems[$productId]['subtotal'] += $item['subtotal'];
                } else {
                    $existingItems[$productId] = $item;
                }
            }
            
            $userCart->items = $existingItems;
            $userCart->save();
            
            // Delete session cart
            $this->cart->delete();
            $this->cart = $userCart;
        } else {
            $this->cart->user_id = $userId;
            $this->cart->save();
        }
    }

    protected function getOrCreateCart(): Cart
    {
        $cart = Cart::where('session_id', $this->sessionId)
                   ->when(auth()->check(), fn($query) => $query->orWhere('user_id', auth()->id()))
                   ->first();

        if (!$cart) {
            $cart = Cart::create([
                'session_id' => $this->sessionId,
                'user_id' => auth()->id(),
                'items' => [],
            ]);
        }

        return $cart;
    }

    protected function recalculateTotals(): void
    {
        $subtotal = $this->getSubtotal();
        $shipping = $this->getShipping();
        $tax = $this->getTax();
        $discount = $this->cart->discount ?? 0;

        $this->cart->update([
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $subtotal + $shipping + $tax - $discount,
        ]);
    }
}