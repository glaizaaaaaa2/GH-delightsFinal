@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#fde8e8">🛒</div>
      <div class="stat-value">{{ $stats['total_orders'] }}</div>
      <div class="stat-label">Total Orders</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#d1fae5">💰</div>
      <div class="stat-value">₱{{ number_format($stats['total_revenue'], 0) }}</div>
      <div class="stat-label">Total Revenue</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#ede9fe">👥</div>
      <div class="stat-value">{{ $stats['total_customers'] }}</div>
      <div class="stat-label">Customers</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#fef3c7">📦</div>
      <div class="stat-value">{{ $stats['total_products'] }}</div>
      <div class="stat-label">Products</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-8">
    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">Recent Orders</h3>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
      </div>
      <table class="table table-hover">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @foreach ($recent_orders as $order)
          <tr>
            <td><code>{{ $order->order_number }}</code></td>
            <td>{{ $order->user->name }}</td>
            <td>₱{{ number_format($order->total, 2) }}</td>
            <td><span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($order->status) }}</span></td>
            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">Quick Actions</h3>
      </div>
      <div class="d-grid gap-2">
        <a href="{{ route('admin.products.create') }}" class="btn btn-gh btn-gh-primary">+ Add Product</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-gh btn-gh-success">+ Add User</a>
        <a href="{{ route('admin.charts.index') }}" class="btn btn-gh btn-gh-warning">📊 View Charts</a>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">⭐ Manage Reviews</a>
      </div>
    </div>

    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">Top Products</h3>
      </div>
      @foreach ($top_products as $product)
        <div class="d-flex align-items-center gap-3 mb-3">
          <img src="{{ $product->primaryPhotoUrl() }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;"/>
          <div class="flex-1">
            <div style="font-weight:600;font-size:0.9rem;">{{ $product->name }}</div>
            <div style="color:#999;font-size:0.8rem;">{{ $product->totalSold() }} sold</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
