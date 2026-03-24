<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * MP8: Home page search using Laravel Scout (database driver = LIKE under the hood).
     * MP6: Filtering by price, category, brand, type.
     */
    public function index(Request $request)
    {
        $search = $request->get('q');

        // Scout database driver performs LIKE search automatically
        if ($search) {
            $query = Product::search($search)->query(function ($q) {
                $q->with('category')->where('status', 'active');
            });

            // Apply extra filters on top of Scout results
            if ($request->filled('min_price')) $query->where('price', '>=', $request->min_price);
            if ($request->filled('max_price')) $query->where('price', '<=', $request->max_price);
            if ($request->filled('category'))  $query->where('category_id', $request->category);
            if ($request->filled('brand'))     $query->where('brand', $request->brand);
            if ($request->filled('type'))      $query->where('type', $request->type);

            $products = $query->paginate(12)->withQueryString();
        } else {
            $query = Product::active()->with('category');

            // MP6: Filters
            if ($request->filled('min_price')) $query->where('price', '>=', $request->min_price);
            if ($request->filled('max_price')) $query->where('price', '<=', $request->max_price);
            if ($request->filled('category'))  $query->where('category_id', $request->category);
            if ($request->filled('brand'))     $query->where('brand', $request->brand);
            if ($request->filled('type'))      $query->where('type', $request->type);

            $products = $query->paginate(12)->withQueryString();
        }

        $categories = Category::all();
        $brands     = Product::active()->whereNotNull('brand')->distinct()->pluck('brand');

        return view('home.index', compact('products', 'categories', 'brands'));
    }

    /**
     * MP8: Explicit LIKE query search fallback.
     */
    public function searchLike(Request $request)
    {
        $q = $request->get('q', '');
        $products = Product::active()
            ->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('description', 'LIKE', "%{$q}%")
                    ->orWhere('brand', 'LIKE', "%{$q}%");
            })
            ->paginate(12)
            ->withQueryString();

        return view('home.search', compact('products', 'q'));
    }

    public function show(Product $product)
    {
        $product->load('photos', 'reviews.user', 'category');
        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)->get();

        return view('home.show', compact('product', 'related'));
    }
}
