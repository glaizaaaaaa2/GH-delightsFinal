@extends('layouts.admin')
@section('title', 'Add Product')
@section('page-title', 'Add New Product')

@section('content')
<div class="card-gh" style="max-width:900px">
  <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label fw-bold">Product Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
          value="{{ old('name') }}" required/>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Type *</label>
        <select name="type" class="form-select">
          <option value="product" {{ old('type') === 'product' ? 'selected' : '' }}>Product</option>
          <option value="service" {{ old('type') === 'service' ? 'selected' : '' }}>Service</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-bold">Category *</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
          <option value="">Select category</option>
          @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-6">
        <label class="form-label fw-bold">Brand</label>
        <input type="text" name="brand" class="form-control" value="{{ old('brand') }}"/>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Price (₱) *</label>
        <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
          value="{{ old('price') }}" required/>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Stock *</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" required/>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-bold">Status</label>
        <select name="status" class="form-select">
          <option value="active" {{ old('status') !== 'inactive' ? 'selected' : '' }}>Active</option>
          <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
      </div>

      <div class="col-12">
        <label class="form-label fw-bold">Description</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-bold">Primary Photo</label>
        <input type="file" name="primary_photo" class="form-control" accept="image/*"/>
        <small class="text-muted">Max 2MB. This is the main display image.</small>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-bold">Additional Photos (gallery)</label>
        <input type="file" name="photos[]" class="form-control" accept="image/*" multiple/>
        <small class="text-muted">Max 10 images, 2MB each.</small>
      </div>

      <div class="col-12">
        <div class="form-check">
          <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="featured"
            {{ old('is_featured') ? 'checked' : '' }}/>
          <label class="form-check-label" for="featured">Featured Product (shown on homepage)</label>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2 mt-4">
      <button type="submit" class="btn btn-gh btn-gh-primary">Save Product</button>
      <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection
