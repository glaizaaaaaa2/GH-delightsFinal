<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\DataTables;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $orders = Order::with('user')->latest();

            return DataTables::of($orders)
                ->addColumn('customer', fn ($o) => $o->user->name ?? '-')
                ->addColumn('status_badge', fn ($o) => '<span class="badge bg-' . $this->statusColor($o->status) . '">' . ucfirst($o->status) . '</span>')
                ->addColumn('actions', fn ($o) => '
                    <a href="' . route('admin.orders.show', $o) . '" class="btn btn-sm btn-info">View</a>
                ')
                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        return view('admin.orders.index');
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled']);

        $order->update(['status' => $request->status]);

        // Generate PDF receipt
        $pdf = Pdf::loadView('pdf.receipt', ['order' => $order->load('items.product', 'user')]);

        // Send email with PDF attachment
        Mail::to($order->user->email)->send(new OrderStatusUpdated($order, $pdf->output()));

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order status updated and email sent.');
    }

    public function receipt(Order $order)
    {
        $order->load('items.product', 'user');
        $pdf = Pdf::loadView('pdf.receipt', compact('order'));
        return $pdf->download('receipt-' . $order->order_number . '.pdf');
    }

    private function statusColor(string $status): string
    {
        return match ($status) {
            'pending'    => 'warning',
            'confirmed'  => 'info',
            'processing' => 'primary',
            'shipped'    => 'secondary',
            'delivered'  => 'success',
            'cancelled'  => 'danger',
            default      => 'light',
        };
    }
}
