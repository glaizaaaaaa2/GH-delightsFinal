<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $reviews = Review::with('user', 'product')->latest();

            return DataTables::of($reviews)
                ->addColumn('customer', fn ($r) => $r->user->name ?? '-')
                ->addColumn('product_name', fn ($r) => $r->product->name ?? '-')
                ->addColumn('stars', fn ($r) => $r->starsHtml())
                ->addColumn('actions', fn ($r) => '
                    <form method="POST" action="' . route('admin.reviews.destroy', $r) . '" class="d-inline" onsubmit="return confirm(\'Delete review?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                ')
                ->rawColumns(['stars', 'actions'])
                ->make(true);
        }

        return view('admin.reviews.index');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review deleted.');
    }
}
