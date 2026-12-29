@php
  $key    = isset($product) ? 'edit-' . $product->id : 'create';
  $useOld = old('_form') === $key;              // only refill the form that was just submitted
  $val    = fn ($field, $default = '') => $useOld ? old($field, $default) : $default;

  $sizeRows = $useOld
      ? old('sizes', [])
      : (isset($product)
          ? $product->stocks->map(fn ($s) => ['size' => $s->size, 'stock' => $s->stock])->values()->all()
          : [['size' => 'One Size', 'stock' => 0]]);

  $selectedCategory = (string) $val('category_id', $product->category_id ?? '');
  $isNewCategory    = $selectedCategory === 'new';
@endphp

<input type="hidden" name="_form" value="{{ $key }}">

@if ($useOld && $errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="mb-3">
  <label class="form-label">Name</label>
  <input type="text" name="name" class="form-control" value="{{ $val('name', $product->name ?? '') }}" required>
</div>

<div class="mb-3">
  <label class="form-label">Short description</label>
  <input type="text" name="short_desc" class="form-control" value="{{ $val('short_desc', $product->short_desc ?? '') }}" required>
</div>

<div class="mb-3">
  <label class="form-label">Description</label>
  <textarea name="description" rows="3" class="form-control" required>{{ $val('description', $product->description ?? '') }}</textarea>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select category-select" required>
      <option value="">-- Select category --</option>
      @foreach ($categories as $category)
        <option value="{{ $category->id }}"
          {{ $selectedCategory === (string) $category->id ? 'selected' : '' }}>
          {{ $category->name }}
        </option>
      @endforeach
      <option value="new" @selected($isNewCategory)>+ Add new category</option>
    </select>
    <input type="text" name="new_category" maxlength="255" placeholder="New category name" aria-label="New category name"
           class="form-control mt-2 new-category {{ $isNewCategory ? '' : 'd-none' }}"
           value="{{ $val('new_category') }}" @required($isNewCategory) @disabled(! $isNewCategory)>
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Material</label>
    <input type="text" name="material" class="form-control" value="{{ $val('material', $product->material ?? '') }}">
  </div>
</div>

<div class="mb-3">
  <label class="form-label">Price (RM)</label>
  <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ $val('price', $product->price ?? '') }}" required>
</div>

<div class="mb-3 size-block" data-next="{{ count($sizeRows) }}">
  <label class="form-label">Stock by size</label>
  <div class="size-rows">
    @foreach ($sizeRows as $i => $row)
      <div class="row g-2 mb-2 size-row">
        <div class="col-5">
          <input type="text" name="sizes[{{ $i }}][size]" class="form-control" placeholder="Size (e.g. M, 23, One Size)" value="{{ $row['size'] }}" required>
        </div>
        <div class="col-4">
          <input type="number" min="0" name="sizes[{{ $i }}][stock]" class="form-control" placeholder="Stock" value="{{ $row['stock'] }}" required>
        </div>
        <div class="col-3">
          <button type="button" class="btn btn-outline-danger w-100 remove-size">Remove</button>
        </div>
      </div>
    @endforeach
  </div>
  <button type="button" class="btn btn-sm btn-outline-primary add-size">+ Add size</button>
</div>

<div class="mb-3">
  <label class="form-label">Image </span></label>
  @if (isset($product) && $product->image)
    <div class="mb-2">
      <img src="{{ asset('storage/' . $product->image) }}" alt="" width="100">
      <small class="text-muted d-block">Upload a new file only if you want to replace it.</small>
    </div>
  @endif
  <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
         accept=".jpg,.jpeg,.png,.webp"
         @required(!isset($product) || !$product->image)>
  @error('image')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>