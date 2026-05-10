<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\SiteSettingsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private SiteSettingsService $settingsService
    ) {}

    public function index(Request $request): View
    {
        $query = Product::with(['primaryImage', 'images', 'category'])
            ->where('status', 'active');

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $perPage = (int) ($this->settingsService->get('products_per_page', '12') ?: 12);
        $products = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        $categories = Category::where('is_active', true)->withCount('activeProducts')->orderBy('order')->get();

        // Top sellers - products ordered by actual sold transaction count
        $topProducts = Product::with(['primaryImage', 'images', 'category'])
            ->where('status', 'active')
            ->withCount(['accountData as sold_count' => function ($q) {
                $q->where('is_sold', true);
            }])
            ->orderByDesc('sold_count')
            ->limit(5)
            ->get();

        return view('welcome', compact('products', 'categories', 'topProducts'));
    }

    public function show(Product $product): View
    {
        $product->load(['images', 'primaryImage', 'availableAccounts', 'category']);

        if ($product->status !== 'active') {
            abort(404, 'Product not found');
        }

        $relatedProducts = Product::with(['primaryImage'])
            ->where('status', 'active')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(3)
            ->get();

        return view('product-detail', compact('product', 'relatedProducts'));
    }
}
