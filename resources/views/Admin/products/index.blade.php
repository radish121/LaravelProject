@extends('layouts.app')

@section('title', 'Product Management - UTHM MerchHub')

@section('content')
{{-- Bootstrap Icons (remove this line if your layout already loads them) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
  .pm-card { border: 1px solid #e5e7eb; border-radius: 18px; background: #fff; overflow: hidden; }
  .pm-toolbar { background: #f8f9fb; border-bottom: 1px solid #e5e7eb; }
  .pm-table { margin: 0; }
  .pm-table thead th { background: #f8f9fb; font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; font-weight: 600; border-bottom: 1px solid #e5e7eb; padding: 1rem .75rem; white-space: nowrap; }
  .pm-table thead th:first-child, .pm-table tbody td:first-child { padding-left: 1.5rem; }
  .pm-table thead th:last-child,  .pm-table tbody td:last-child  { padding-right: 1.5rem; }
  .pm-table tbody td { padding: 1rem .75rem; vertical-align: middle; border-color: #eef0f3; }
  .pm-table tbody tr:last-child td { border-bottom: 0; }
  .pm-thumb { width: 52px; height: 52px; object-fit: cover; border-radius: 12px; border: 1px solid #e5e7eb; background: #f3f4f6; flex-shrink: 0; }
  .pm-thumb-empty { display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: .65rem; }
  .pm-desc { max-width: 230px; font-size: .85rem; color: #6b7280; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .pm-pill { display: inline-block; padding: .3rem .8rem; border-radius: 999px; font-size: .8rem; font-weight: 500; white-space: nowrap; }
  .pm-pill.cat { background: #e0ecff; color: #1e40af; }
  .pm-pill.ok  { background: #e3f6ea; color: #15803d; }
  .pm-pill.low { background: #fff3cd; color: #8a6100; }
  .pm-pill.out { background: #fde8e8; color: #b42318; }
  .pm-chips .pm-pill { margin: 0 .25rem .3rem 0; padding: .2rem .65rem; font-size: .75rem; }
  .pm-icon-btn { width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; padding: 0; background: #fff; border: 1px solid #dee2e6; border-radius: 10px; color: #212529; transition: background .15s; }
  .pm-icon-btn:hover { background: #f3f4f6; }
  .pm-icon-btn.danger:hover { background: #fde8e8; color: #b42318; border-color: #f5c2c2; }
  .pm-empty { padding: 3rem 1rem; text-align: center; color: #6b7280; }
</style>

@php
  $chip = fn ($n) => $n == 0 ? 'out' : ($n <= 5 ? 'low' : 'ok');
@endphp

<div class="container py-5 px-4" style="max-width: 1120px;">

  {{-- Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
      <div class="text-uppercase text-muted" style="letter-spacing: .06em;">Admin</div>
      <h2 class="fw-bold mb-0">Product management</h2>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Dashboard
      </a>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-create">
        <i class="bi bi-plus-lg me-1"></i> Add new product
      </button>
    </div>
  </div>

  @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="pm-card">

    {{-- Search / filter toolbar --}}
    <form method="GET" action="{{ route('admin.products.index') }}" class="pm-toolbar d-flex flex-wrap align-items-center gap-2 p-3 px-4">
      <div class="input-group" style="max-width: 340px;">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name or material">
      </div>

      <select name="category" class="form-select w-auto">
        <option value="">All categories</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
          </option>
        @endforeach
      </select>

      <select name="stock" class="form-select w-auto">
        <option value="">All stock</option>
        <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low stock</option>
        <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of stock</option>
      </select>

      @if (request('q') || request('category') || request('stock'))
        <a href="{{ route('admin.products.index') }}" class="btn btn-link text-decoration-none">Clear</a>
      @endif

      <button type="submit" class="btn btn-dark ms-auto px-4">Search</button>
    </form>

    {{-- Table --}}
    <div class="table-responsive">
      <table class="table pm-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Material</th>
            <th>Price</th>
            <th>Stock</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($products as $product)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-3">
                  @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="pm-thumb">
                  @else
                    <div class="pm-thumb pm-thumb-empty">No img</div>
                  @endif
                  <div>
                    <div class="fw-semibold">{{ $product->name }}</div>
                    <div class="pm-desc" title="{{ $product->short_desc }}">
                      {{ $product->short_desc ?: 'ID #' . $product->id }}
                    </div>
                  </div>
                </div>
              </td>
              <td>
                @if ($product->category)
                  <span class="pm-pill cat">{{ $product->category->name }}</span>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td>{{ $product->material ?: '—' }}</td>
              <td class="fw-semibold text-nowrap">RM {{ number_format($product->price, 2) }}</td>
              <td class="pm-chips" style="min-width: 180px;">
                @forelse ($product->stocks as $s)
                  <span class="pm-pill {{ $chip($s->stock) }}">{{ $s->size }}: {{ $s->stock }}</span>
                @empty
                  <span class="text-muted">No sizes</span>
                @endforelse
              </td>
              <td class="text-end text-nowrap">
                <button type="button" class="pm-icon-btn" title="View" aria-label="View"
                        data-bs-toggle="modal" data-bs-target="#modal-view-{{ $product->id }}">
                  <i class="bi bi-eye-fill"></i>
                </button>
                <button type="button" class="pm-icon-btn" title="Update" aria-label="Update"
                        data-bs-toggle="modal" data-bs-target="#modal-edit-{{ $product->id }}">
                  <i class="bi bi-pencil-fill"></i>
                </button>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="pm-icon-btn danger" title="Delete" aria-label="Delete">
                    <i class="bi bi-trash-fill"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6">
                <div class="pm-empty">
                  @if (request('q') || request('category') || request('stock'))
                    <div class="fw-semibold mb-1">No products match your search.</div>
                    <a href="{{ route('admin.products.index') }}">Clear filters</a>
                  @else
                    <div class="fw-semibold mb-2">No products yet.</div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-create">
                      + Add your first product
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Footer --}}
    @if ($products->total() > 0)
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-4 py-3 border-top">
        <span class="text-muted">
          Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} products
        </span>
        {{ $products->links() }}
      </div>
    @endif
  </div>
</div>

{{-- Add new product modal --}}
<div class="modal fade" id="modal-create" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <form class="modal-content border-0 shadow" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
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
        <button type="submit" class="btn btn-primary">Save product</button>
      </div>
    </form>
  </div>
</div>

@foreach ($products as $product)
  {{-- View modal (read-only) --}}
  <div class="modal fade" id="modal-view-{{ $product->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow">
        <div class="modal-header">
          <h5 class="modal-title">{{ $product->name }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-4">
            <div class="col-md-4">
              @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded-3 border">
              @else
                <div class="pm-thumb pm-thumb-empty w-100" style="height: 180px;">No image</div>
              @endif
            </div>
            <div class="col-md-8">
              <dl class="row mb-0">
                <dt class="col-sm-4 text-muted fw-normal">Category</dt>
                <dd class="col-sm-8">{{ $product->category->name ?? '—' }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Material</dt>
                <dd class="col-sm-8">{{ $product->material ?: '—' }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Price</dt>
                <dd class="col-sm-8 fw-semibold">RM {{ number_format($product->price, 2) }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Short description</dt>
                <dd class="col-sm-8">{{ $product->short_desc ?: '—' }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Description</dt>
                <dd class="col-sm-8">{{ $product->description ?: '—' }}</dd>

                <dt class="col-sm-4 text-muted fw-normal">Stock by size</dt>
                <dd class="col-sm-8 pm-chips">
                  @foreach ($product->stocks as $s)
                    <span class="pm-pill {{ $chip($s->stock) }}">{{ $s->size }}: {{ $s->stock }}</span>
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
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <form class="modal-content border-0 shadow" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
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

{{-- Show the text box when "+ Add new category" is picked --}}
<script>
  document.addEventListener('change', (e) => {
    if (!e.target.classList.contains('category-select')) return;
    const input = e.target.parentElement.querySelector('.new-category');
    const isNew = e.target.value === 'new';
    input.classList.toggle('d-none', !isNew);
    input.disabled = !isNew;
    input.required = isNew;
    if (isNew) input.focus();
  });
</script>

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