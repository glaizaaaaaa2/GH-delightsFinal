<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function index()
    {
        return view('admin.charts.index');
    }

    /**
     * MP7: Yearly sales bar chart data.
     */
    public function yearlySales(Request $request)
    {
        $year = $request->get('year', now()->year);

        $data = Order::whereYear('created_at', $year)
            ->where('status', '!=', 'cancelled')
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $labels  = collect(range(1, 12))->map(fn ($m) => date('M', mktime(0, 0, 0, $m, 1)));
        $totals  = collect(range(1, 12))->map(fn ($m) => $data->get($m)?->total ?? 0);
        $counts  = collect(range(1, 12))->map(fn ($m) => $data->get($m)?->orders ?? 0);

        return response()->json(compact('labels', 'totals', 'counts'));
    }

    /**
     * MP7: Sales bar chart with date range.
     */
    public function salesByDateRange(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date|after_or_equal:start',
        ]);

        $data = Order::whereBetween('created_at', [$request->start, $request->end . ' 23:59:59'])
            ->where('status', '!=', 'cancelled')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'labels' => $data->pluck('date'),
            'totals' => $data->pluck('total'),
        ]);
    }

    /**
     * MP7: Pie chart - % of total sales per product.
     */
    public function salesByProduct()
    {
        $data = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.subtotal) as total'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json([
            'labels' => $data->pluck('name'),
            'totals' => $data->pluck('total'),
        ]);
    }
}
