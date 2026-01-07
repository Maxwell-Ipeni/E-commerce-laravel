<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductComparison;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ProductComparisonController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['addToComparison', 'removeFromComparison']);
        $this->middleware('throttle:30,1')->only(['addToComparison', 'removeFromComparison']);
    }

    /**
     * Display all comparisons for the authenticated user.
     */
    public function index(): View
    {
        $comparisons = ProductComparison::forUser(Auth::id())
            ->active()
            ->with(['products' => function ($query) {
                $query->select('id', 'name', 'slug', 'price', 'compare_price', 'images', 'stock_quantity');
            }])
            ->latest()
            ->paginate(10);

        return view('comparisons.index', compact('comparisons'));
    }

    /**
     * Show the form for creating a new comparison.
     */
    public function create(): View
    {
        $products = Product::active()
            ->select('id', 'name', 'slug', 'price', 'compare_price', 'images', 'stock_quantity')
            ->orderBy('name')
            ->get();

        return view('comparisons.create', compact('products'));
    }

    /**
     * Store a newly created comparison in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'products' => 'required|array|min:2|max:6',
            'products.*' => 'exists:products,id',
        ]);

        $comparison = ProductComparison::create([
            'user_id' => Auth::id(),
            'name' => $request->name ?: 'Product Comparison ' . date('M j, Y'),
            'is_active' => true,
        ]);

        $comparison->products()->attach($request->products);

        return redirect()
            ->route('comparisons.show', $comparison)
            ->with('success', 'Product comparison created successfully!');
    }

    /**
     * Display the specified comparison.
     */
    public function show(ProductComparison $comparison): View
    {
        // Ensure user can only view their own comparisons
        if (Auth::check() && $comparison->user_id !== Auth::id()) {
            abort(403);
        }

        $comparison->load(['products' => function ($query) {
            $query->select('id', 'name', 'slug', 'price', 'compare_price', 'images', 'stock_quantity', 'description', 'created_at');
        }]);

        return view('comparisons.show', compact('comparison'));
    }

    /**
     * Show the form for editing the specified comparison.
     */
    public function edit(ProductComparison $comparison): View
    {
        // Ensure user can only edit their own comparisons
        if ($comparison->user_id !== Auth::id()) {
            abort(403);
        }

        $comparison->load('products');
        $availableProducts = Product::active()
            ->select('id', 'name', 'slug', 'price', 'compare_price', 'images', 'stock_quantity')
            ->orderBy('name')
            ->get();

        return view('comparisons.edit', compact('comparison', 'availableProducts'));
    }

    /**
     * Update the specified comparison in storage.
     */
    public function update(Request $request, ProductComparison $comparison): RedirectResponse
    {
        // Ensure user can only update their own comparisons
        if ($comparison->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'nullable|string|max:255',
            'products' => 'required|array|min:2|max:6',
            'products.*' => 'exists:products,id',
        ]);

        $comparison->update([
            'name' => $request->name ?: $comparison->name,
        ]);

        $comparison->products()->sync($request->products);

        return redirect()
            ->route('comparisons.show', $comparison)
            ->with('success', 'Comparison updated successfully!');
    }

    /**
     * Remove the specified comparison from storage.
     */
    public function destroy(ProductComparison $comparison): RedirectResponse
    {
        // Ensure user can only delete their own comparisons
        if ($comparison->user_id !== Auth::id()) {
            abort(403);
        }

        $comparison->delete();

        return redirect()
            ->route('comparisons.index')
            ->with('success', 'Comparison deleted successfully!');
    }

    /**
     * Add a product to comparison (AJAX endpoint).
     */
    public function addToComparison(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Get or create comparison for user or session
        $comparison = $this->getOrCreateComparison();

        // Check if product is already in comparison
        if ($comparison->hasProduct($product)) {
            return response()->json([
                'success' => false,
                'message' => 'Product is already in your comparison list.',
            ], 409);
        }

        // Check if comparison has reached maximum products
        if ($comparison->getProductCount() >= 6) {
            return response()->json([
                'success' => false,
                'message' => 'You can compare maximum 6 products at once.',
            ], 400);
        }

        $comparison->addProduct($product);

        return response()->json([
            'success' => true,
            'message' => 'Product added to comparison!',
            'comparison_count' => $comparison->getProductCount(),
            'comparison_url' => route('comparisons.show', $comparison),
        ]);
    }

    /**
     * Remove a product from comparison (AJAX endpoint).
     */
    public function removeFromComparison(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);
        $comparison = $this->getActiveComparison();

        if (!$comparison) {
            return response()->json([
                'success' => false,
                'message' => 'No active comparison found.',
            ], 404);
        }

        $comparison->removeProduct($product);

        // If comparison is empty after removing, delete it
        if ($comparison->getProductCount() === 0) {
            $comparison->delete();
            return response()->json([
                'success' => true,
                'message' => 'Product removed and comparison deleted as it was empty.',
                'comparison_count' => 0,
                'comparison_url' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product removed from comparison!',
            'comparison_count' => $comparison->getProductCount(),
            'comparison_url' => route('comparisons.show', $comparison),
        ]);
    }

    /**
     * Get current comparison status (AJAX endpoint).
     */
    public function getComparisonStatus(): JsonResponse
    {
        $comparison = $this->getActiveComparison();

        if (!$comparison) {
            return response()->json([
                'has_comparison' => false,
                'count' => 0,
                'products' => [],
            ]);
        }

        $products = $comparison->products()
            ->select('id', 'name', 'slug', 'price', 'compare_price', 'images', 'stock_quantity')
            ->get();

        return response()->json([
            'has_comparison' => true,
            'count' => $comparison->getProductCount(),
            'products' => $products,
            'comparison_url' => route('comparisons.show', $comparison),
        ]);
    }

    /**
     * Get or create a comparison for the current user or session.
     */
    private function getOrCreateComparison(): ProductComparison
    {
        // Try to get existing active comparison
        $comparison = $this->getActiveComparison();

        if (!$comparison) {
            // Create new comparison
            $comparison = ProductComparison::create([
                'user_id' => Auth::id(),
                'session_id' => Auth::guest() ? Session::getId() : null,
                'name' => 'Product Comparison ' . date('M j, Y'),
                'is_active' => true,
            ]);
        }

        return $comparison;
    }

    /**
     * Get the active comparison for the current user or session.
     */
    private function getActiveComparison(): ?ProductComparison
    {
        if (Auth::check()) {
            return ProductComparison::forUser(Auth::id())
                ->active()
                ->with('products')
                ->first();
        } else {
            return ProductComparison::forSession(Session::getId())
                ->active()
                ->with('products')
                ->first();
        }
    }
}