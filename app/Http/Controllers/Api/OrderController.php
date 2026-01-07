<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderCollection;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request): OrderCollection
    {
        $orders = $request->user()
            ->orders()
            ->with(['orderItems.product', 'user'])
            ->latest()
            ->paginate($request->get('per_page', 15));

        return new OrderCollection($orders);
    }

    public function show(Order $order): OrderResource|JsonResponse
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $order->load(['orderItems.product', 'user']);

        return new OrderResource($order);
    }

    public function store(Request $request): OrderResource|JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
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

        try {
            $order = \DB::transaction(function () use ($validated) {
                $totalAmount = 0;
                $orderItems = [];

                // Calculate total and validate stock
                foreach ($validated['items'] as $item) {
                    $product = \App\Models\Product::findOrFail($item['product_id']);
                    
                    if (!$product->is_active || $product->stock_quantity < $item['quantity']) {
                        throw ValidationException::withMessages([
                            "items.{$product->id}" => "Product '{$product->name}' is not available or has insufficient stock."
                        ]);
                    }

                    $subtotal = $product->price * $item['quantity'];
                    $totalAmount += $subtotal;

                    $orderItems[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }

                // Create order
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'pending',
                    'shipping_address' => $validated['shipping_address'],
                    'billing_address' => $validated['billing_address'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                // Create order items
                $order->orderItems()->createMany($orderItems);

                // Update product stock
                foreach ($validated['items'] as $item) {
                    $product = \App\Models\Product::find($item['product_id']);
                    $product->decrementStock($item['quantity']);
                }

                return $order;
            });

            $order->load(['orderItems.product', 'user']);

            return new OrderResource($order);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'There was an error processing your order.',
                'errors' => $e instanceof ValidationException ? $e->errors() : []
            ], 500);
        }
    }
}