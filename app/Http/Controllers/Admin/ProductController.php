<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Imports\ProductsImport;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $products = Product::withTrashed()->with('category')->latest();

            return DataTables::of($products)
                ->addColumn('category_name', fn ($p) => $p->category->name ?? '-')
                ->addColumn('photo', fn ($p) => '<img src="' . $p->primaryPhotoUrl() . '" width="60" class="rounded">')
                ->addColumn('status_badge', fn ($p) => $p->trashed()
                    ? '<span class="badge bg-danger">Deleted</span>'
                    : ($p->status === 'active'
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-secondary">Inactive</span>'))
                ->addColumn('actions', function ($p) {
                    if ($p->trashed()) {
                        return '<form method="POST" action="' . route('admin.products.restore', $p->id) . '" class="d-inline">
                            ' . csrf_field() . method_field('PATCH') . '
                            <button class="btn btn-sm btn-success">Restore</button>
                        </form>';
                    }
                    return '<a href="' . route('admin.products.edit', $p) . '" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="' . route('admin.products.destroy', $p) . '" class="d-inline" onsubmit="return confirm(\'Delete this product?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>';
                })
                ->rawColumns(['photo', 'status_badge', 'actions'])
                ->make(true);
        }

        return view('admin.products.index');
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            // Primary photo
            if ($request->hasFile('primary_photo')) {
                $data['primary_photo'] = $request->file('primary_photo')
                    ->store('products/primary', 'public');
            }

            $product = Product::create($data);

            // Multiple photos
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $i => $photo) {
                    $path = $photo->store('products/gallery', 'public');
                    ProductPhoto::create(['product_id' => $product->id, 'path' => $path, 'order' => $i]);
                }
            }

            DB::commit();
            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Failed: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('photos');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('primary_photo')) {
                Storage::disk('public')->delete($product->primary_photo);
                $data['primary_photo'] = $request->file('primary_photo')
                    ->store('products/primary', 'public');
            }

            $product->update($data);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $i => $photo) {
                    $path = $photo->store('products/gallery', 'public');
                    ProductPhoto::create(['product_id' => $product->id, 'path' => $path, 'order' => $i]);
                }
            }

            DB::commit();
            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Failed: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product moved to trash.');
    }

    public function restore(int $id)
    {
        Product::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Product restored.');
    }

    public function deletePhoto(ProductPhoto $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();
        return back()->with('success', 'Photo removed.');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls,csv|max:5120']);
        Excel::import(new ProductsImport, $request->file('file'));
        return back()->with('success', 'Products imported successfully.');
    }
}
