@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Products / Services')

@section('content')
<div class="card-gh">
  <div class="card-gh-header">
    <h3 class="card-gh-title">All Products</h3>
    <div class="d-flex gap-2">
      <!-- Excel Import -->
      <button class="btn btn-gh btn-gh-success" data-bs-toggle="modal" data-bs-target="#importModal">
        📥 Import Excel
      </button>
      <a href="{{ route('admin.products.create') }}" class="btn btn-gh btn-gh-primary">+ Add Product</a>
    </div>
  </div>

  <table id="productsTable" class="table table-hover w-100">
    <thead>
      <tr>
        <th>Photo</th><th>Name</th><th>Category</th>
        <th>Price</th><th>Stock</th><th>Status</th><th>Actions</th>
      </tr>
    </thead>
  </table>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Import Products from Excel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('admin.products.import') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <p class="text-muted small mb-3">
            Excel columns required: <code>name | description | price | stock | brand | type | category</code>
          </p>
          <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required/>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Import</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$('#productsTable').DataTable({
  processing: true,
  serverSide: true,
  ajax: '{{ route('admin.products.index') }}',
  columns: [
    { data: 'photo', orderable: false, searchable: false },
    { data: 'name' },
    { data: 'category_name' },
    { data: 'price', render: data => '₱' + parseFloat(data).toFixed(2) },
    { data: 'stock' },
    { data: 'status_badge', orderable: false, searchable: false },
    { data: 'actions', orderable: false, searchable: false },
  ],
  pageLength: 15,
  order: [[1, 'asc']],
});
</script>
@endpush
