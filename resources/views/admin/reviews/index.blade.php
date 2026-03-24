@extends('layouts.admin')
@section('title', 'Reviews')
@section('page-title', 'Product Reviews')

@section('content')
<div class="card-gh">
  <div class="card-gh-header">
    <h3 class="card-gh-title">All Reviews</h3>
  </div>
  <table id="reviewsTable" class="table table-hover w-100">
    <thead>
      <tr><th>Customer</th><th>Product</th><th>Rating</th><th>Review</th><th>Date</th><th>Actions</th></tr>
    </thead>
  </table>
</div>
@endsection

@push('scripts')
<script>
$('#reviewsTable').DataTable({
  processing: true, serverSide: true,
  ajax: '{{ route('admin.reviews.index') }}',
  columns: [
    { data: 'customer' },
    { data: 'product_name' },
    { data: 'stars', orderable: false, searchable: false },
    { data: 'body', render: d => d ? d.substring(0,80) + '...' : '-' },
    { data: 'created_at', render: d => d ? d.substring(0,10) : '-' },
    { data: 'actions', orderable: false, searchable: false },
  ],
});
</script>
@endpush
