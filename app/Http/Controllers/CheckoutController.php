<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
        $this->middleware('auth');
    }

    public function index(Request $request): View|RedirectResponse
    {
        $cartItems = $this->cartService->getItems();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $user = auth()->user();
        
        return view('checkout.index', [
            'cartItems' => $cartItems,
            'cart' => $this->cartService->getCart(),
            'subtotal' => $this->cartService->getSubtotal(),
            'shipping' => $this->cartService->getShipping(),
            'tax' => $this->cartService->getTax(),
            'total' => $this->cartService->getTotal(),
            'user' => $user,
        ]);
    }

    public function process(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'shipping_address' => 'required|array',
                'shipping_address.first_name' => 'required|string|max:255',
                'shipping_address.last_name' => 'required|string|max:255',
                'shipping_address.email' => 'required|email|max:255',
                'shipping_address.phone' => 'required|string|max:20',
                'shipping_address.address' => 'required|string|max:255',
                'shipping_address.city' => 'required|string|max:100',
                'shipping_address.state' => 'required|string|max:100',
                'shipping_address.postal_code' => 'required|string|max:20',
                'shipping_address.country' => 'required|string|max:100',
                'billing_address' => 'required|array',
                'billing_address.first_name' => 'required|string|max:255',
                'billing_address.last_name' => 'required|string|max:255',
                'billing_address.email' => 'required|email|max:255',
                'billing_address.phone' => 'required|string|max:20',
                'billing_address.address' => 'required|string|max:255',
                'billing_address.city' => 'required|string|max:100',
                'billing_address.state' => 'required|string|max:100',
                'billing_address.postal_code' => 'required|string|max:20',
                'billing_address.country' => 'required|string|max:100',
                'payment_method' => 'required|in:stripe,paypal,cod',
                'notes' => 'nullable|string|max:1000',
            ]);

            $cartItems = $this->cartService->getItems();
            
            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty');
            }

            // Validate stock availability
            foreach ($cartItems as $cartItem) {
                if (!$cartItem->product || !$cartItem->product->is_in_stock || $cartItem->product->stock_quantity < $cartItem->quantity) {
                    return redirect()->route('cart.index')->with('error', 
                        "Product '{$cartItem->name}' is no longer available or has insufficient stock.");
                }
            }

            // Create order
            $order = $this->createOrder($request);
            
            // Process payment based on method
            $paymentResult = $this->processPayment($order, $request->payment_method);
            
            if (!$paymentResult['success']) {
                $order->delete();
                return redirect()->back()->with('error', $paymentResult['message']);
            }

            // Update product stock
            $this->updateProductStock($cartItems);
            
            // Clear cart
            $this->cartService->clear();
            
            return redirect()->route('checkout.success', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'There was an error processing your order. Please try again.');
        }
    }

    public function success(Order $order): View
    {
        return view('checkout.success', compact('order'));
    }

    public function cancel(): RedirectResponse
    {
        return redirect()->route('cart.index')->with('info', 'Checkout cancelled. Your cart is still available.');
    }

    protected function createOrder(Request $request): Order
    {
        $cartItems = $this->cartService->getItems();
        $cart = $this->cartService->getCart();
        
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_amount' => $this->cartService->getTotal(),
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'billing_address' => $request->billing_address,
            'notes' => $request->notes,
        ]);

        // Create order items
        foreach ($cartItems as $cartItem) {
            $order->orderItems()->create([
                'product_id' => $cartItem->product->id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->price,
                'subtotal' => $cartItem->subtotal,
            ]);
        }

        return $order;
    }

    protected function processPayment(Order $order, string $paymentMethod): array
    {
        // In a real application, integrate with actual payment gateways
        // For demo purposes, we'll simulate payment processing
        
        switch ($paymentMethod) {
            case 'stripe':
                // Simulate Stripe payment
                sleep(2); // Simulate processing time
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                ]);
                return ['success' => true, 'message' => 'Payment successful'];
                
            case 'paypal':
                // Simulate PayPal payment
                sleep(2);
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                ]);
                return ['success' => true, 'message' => 'Payment successful'];
                
            case 'cod':
                // Cash on delivery - payment pending until delivery
                $order->update([
                    'payment_status' => 'pending',
                    'status' => 'processing',
                ]);
                return ['success' => true, 'message' => 'Order placed (Cash on Delivery)'];
                
            default:
                return ['success' => false, 'message' => 'Invalid payment method'];
        }
    }

    protected function updateProductStock($cartItems): void
    {
        foreach ($cartItems as $cartItem) {
            $cartItem->product->decrementStock($cartItem->quantity);
        }
    }
}