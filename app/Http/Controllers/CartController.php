<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(): View
    {
        $cart = $this->cartService->getCart();
        $cartItems = $this->cartService->getItems();
        
        return view('cart.index', [
            'cartItems' => $cartItems,
            'subtotal' => $this->cartService->getSubtotal(),
            'shipping' => $this->cartService->getShipping(),
            'tax' => $this->cartService->getTax(),
            'total' => $this->cartService->getTotal(),
            'cartCount' => $this->cartService->getItemCount(),
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1|max:99'
            ]);

            $product = Product::findOrFail($request->product_id);
            $result = $this->cartService->addProduct($product, $request->quantity);

            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function update(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'item_id' => 'required|string',
                'quantity' => 'required|integer|min:1|max:99'
            ]);

            $result = $this->cartService->updateItem($request->item_id, $request->quantity);

            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function remove(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'item_id' => 'required|string'
            ]);

            $result = $this->cartService->removeItem($request->item_id);

            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function clear()
    {
        $this->cartService->clear();
        
        return redirect()->route('cart.index')->with('success', 'Cart cleared');
    }

    public function applyCoupon(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'code' => 'required|string|max:50'
            ]);

            $result = $this->cartService->applyCoupon($request->code);

            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function removeCoupon()
    {
        $this->cartService->removeCoupon();
        
        return response()->json([
            'success' => true,
            'message' => 'Coupon removed',
            'totals' => [
                'subtotal' => $this->cartService->getSubtotal(),
                'shipping' => $this->cartService->getShipping(),
                'tax' => $this->cartService->getTax(),
                'total' => $this->cartService->getTotal(),
            ]
        ]);
    }

    public function getCount(): JsonResponse
    {
        return response()->json([
            'count' => $this->cartService->getItemCount()
        ]);
    }
}