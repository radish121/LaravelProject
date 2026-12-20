@extends('layouts.app')

@section('title', 'Product Management - UTHM MerchHub')

@section('content')
<div class="container py-5 px-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Product Management</h2>
    <div>
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Back</a>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-create">
        + Add new product
      </button>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Material</th>
          <th>Price (RM)</th>
          <th>Stock</th>
          <th style="width: 220px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($products as $product)
          <tr>
            <td>{{ $product->id }}</td>
            <td>
              @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="60" height="60" style="object-fit: cover;">
              @else
                <span class="text-muted">No image</span>
              @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name ?? '-' }}</td>
            <td>{{ $product->material ?? '-' }}</td>
            <td>{{ number_format($product->price, 2) }}</td>
            <td>
              @foreach ($product->stocks as $s)
                <span class="badge {{ $s->stock <= 5 ? 'bg-danger' : 'bg-success' }}">{{ $s->size }}: {{ $s->stock }}</span>
              @endforeach
            </td>
            <td>
              <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal-view-{{ $product->id }}">View</button>
              <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modal-edit-{{ $product->id }}">Update</button>
              <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete this product?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center text-muted">No products yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $products->links() }}
</div>

{{-- Add new product modal --}}
<div class="modal fade" id="modal-create" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <form class="modal-content" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add new product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        @include('Admin.products._form', ['product' => null])
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

@foreach ($products as $product)
  {{-- View modal (read-only) --}}
  <div class="modal fade" id="modal-view-{{ $product->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">{{ $product->name }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded">
              @else
                <div class="text-muted">No image</div>
              @endif
            </div>
            <div class="col-md-8">
              <dl class="row mb-0">
                <dt class="col-sm-4">Category</dt>
                <dd class="col-sm-8">{{ $product->category->name ?? '-' }}</dd>

                <dt class="col-sm-4">Material</dt>
                <dd class="col-sm-8">{{ $product->material ?? '-' }}</dd>

                <dt class="col-sm-4">Price</dt>
                <dd class="col-sm-8">RM {{ number_format($product->price, 2) }}</dd>

                <dt class="col-sm-4">Short description</dt>
                <dd class="col-sm-8">{{ $product->short_desc ?? '-' }}</dd>

                <dt class="col-sm-4">Description</dt>
                <dd class="col-sm-8">{{ $product->description ?? '-' }}</dd>

                <dt class="col-sm-4">Stock by size</dt>
                <dd class="col-sm-8">
                  @foreach ($product->stocks as $s)
                    <span class="badge {{ $s->stock <= 5 ? 'bg-danger' : 'bg-success' }}">{{ $s->size }}: {{ $s->stock }}</span>
                  @endforeach
                </dd>
              </dl>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Update modal --}}
  <div class="modal fade" id="modal-edit-{{ $product->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <form class="modal-content" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Update product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          @include('Admin.products._form', ['product' => $product])
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
@endforeach

{{-- Reopen the modal if validation failed --}}
@if ($errors->any() && old('_form'))
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      new bootstrap.Modal(document.getElementById("modal-{{ old('_form') }}")).show();
    });
  </script>
@endif

{{-- Add / remove size rows inside the form --}}
<script>
  document.addEventListener('click', (e) => {
    if (e.target.classList.contains('add-size')) {
      const block = e.target.closest('.size-block');
      const i = parseInt(block.dataset.next);
      const row = document.createElement('div');
      row.className = 'row g-2 mb-2 size-row';
      row.innerHTML = `
        <div class="col-5"><input type="text" name="sizes[${i}][size]" class="form-control" placeholder="Size (e.g. M, 23, One Size)" required></div>
        <div class="col-4"><input type="number" min="0" name="sizes[${i}][stock]" class="form-control" placeholder="Stock" value="0" required></div>
        <div class="col-3"><button type="button" class="btn btn-outline-danger w-100 remove-size">Remove</button></div>`;
      block.querySelector('.size-rows').appendChild(row);
      block.dataset.next = i + 1;
    }
    if (e.target.classList.contains('remove-size')) {
      e.target.closest('.size-row').remove();
    }
  });
</script>
@endsection