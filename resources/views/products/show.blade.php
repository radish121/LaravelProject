@extends('layouts.app')

@section('title', $product->name)

@push('styles')
<style>
  :root {
    --pd-ink: #0f172a;
    --pd-ink-soft: #334155;
    --pd-muted: #64748b;
    --pd-accent: #2563eb;
    --pd-accent-hover: #1d4ed8;
    --pd-surface: #ffffff;
    --pd-surface-subtle: #f8fafc;
    --pd-surface-elevated: #f1f5f9;
    --pd-border: rgba(15, 23, 42, 0.08);
    --pd-border-accent: rgba(37, 99, 235, 0.28);
    --pd-ease: cubic-bezier(0.22, 1, 0.36, 1);
  }

  /* Navy buttons upgraded to modern pill/rounded controls */
  .pd-btn-navy {
    --bs-btn-color: #fff;
    --bs-btn-bg: var(--pd-ink);
    --bs-btn-border-color: var(--pd-ink);
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: var(--pd-accent);
    --bs-btn-hover-border-color: var(--pd-accent);
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: var(--pd-accent-hover);
    --bs-btn-active-border-color: var(--pd-accent-hover);
    --bs-btn-disabled-color: rgba(255, 255, 255, 0.7);
    --bs-btn-disabled-bg: #94a3b8;
    --bs-btn-disabled-border-color: #94a3b8;
    border-radius: 999px;
    padding-top: 0.72rem;
    padding-bottom: 0.72rem;
    font-weight: 600;
    letter-spacing: -0.01em;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.14);
    transition: transform 0.3s var(--pd-ease), box-shadow 0.3s var(--pd-ease), background-color 0.25s ease, border-color 0.25s ease;
  }

  .pd-btn-navy:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px -4px rgba(37, 99, 235, 0.32);
  }

  .pd-btn-outline-navy {
    --bs-btn-color: var(--pd-ink-soft);
    --bs-btn-border-color: var(--pd-border);
    --bs-btn-hover-color: var(--pd-ink);
    --bs-btn-hover-bg: #eff6ff;
    --bs-btn-hover-border-color: var(--pd-border-accent);
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: var(--pd-ink);
    --bs-btn-active-border-color: var(--pd-ink);
    --bs-btn-disabled-color: #cbd5e1;
    --bs-btn-disabled-border-color: rgba(15, 23, 42, 0.05);
    background: var(--pd-surface-subtle);
    border-radius: 12px;
    min-width: 3.1rem;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.25s var(--pd-ease);
  }

  .btn-check:checked + .pd-btn-outline-navy {
    background: var(--pd-ink);
    border-color: var(--pd-ink);
    color: #fff;
    box-shadow: 0 6px 14px rgba(15, 23, 42, 0.16);
  }

  .pd-pills .nav-link {
    color: var(--pd-ink-soft);
    border-radius: 999px;
  }

  .pd-pills .nav-link.active {
    background: var(--pd-ink);
    color: #fff;
  }

  .pd-link {
    color: var(--pd-accent);
    font-weight: 600;
    text-decoration: none;
  }

  .pd-link:hover {
    color: var(--pd-accent-hover);
    text-decoration: underline;
  }

  /* Breadcrumb polish */
  .breadcrumb {
    font-size: 0.85rem;
    margin-bottom: 1.75rem;
  }

  .breadcrumb a {
    text-decoration: none;
    color: var(--pd-muted) !important;
    transition: color 0.2s ease;
  }

  .breadcrumb a:hover {
    color: var(--pd-accent) !important;
  }

  /* Product image studio frame */
  .pd-image-frame {
    position: relative;
    width: 100%;
    max-width: 490px;
    aspect-ratio: 1 / 1;
    background:
      radial-gradient(circle at 50% 35%, #ffffff 0%, var(--pd-surface-elevated) 100%);
    border: 1px solid var(--pd-border);
    border-radius: 28px;
    overflow: hidden;
    margin: 0 auto;
    box-shadow:
      0 1px 2px rgba(15, 23, 42, 0.03),
      0 16px 36px -12px rgba(15, 23, 42, 0.08);
    transition: border-color 0.35s ease, box-shadow 0.4s var(--pd-ease);
  }

  .pd-image-frame:hover {
    border-color: var(--pd-border-accent);
    box-shadow:
      0 4px 12px rgba(15, 23, 42, 0.04),
      0 24px 44px -12px rgba(37, 99, 235, 0.14);
  }

  .pd-image-frame img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 3.25rem;
    filter: drop-shadow(0 12px 18px rgba(15, 23, 42, 0.1));
    transition: transform 0.5s var(--pd-ease);
  }

  .pd-image-frame:hover img {
    transform: scale(1.05);
  }

  /* Product details panel */
  
  .pd-details {
    height: 100%;
    padding-top: 0.25rem;
    
  }

  .pd-details .h2 {
    font-family: "Bricolage Grotesque", sans-serif;
    font-weight: 800;
    letter-spacing: -0.035em;
    color: var(--pd-ink);
  }

  .pd-details .h3 {
    font-family: "Bricolage Grotesque", sans-serif;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--pd-ink);
  }

  .pd-details form .form-control {
    border-radius: 12px;
    border-color: var(--pd-border);
    background-color: var(--pd-surface-subtle);
    font-weight: 600;
    color: var(--pd-ink);
  }

  .pd-details form .form-control:focus {
    background-color: #fff;
    border-color: var(--pd-accent);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
  }

  /* Reviews section */
  #reviews {
    border-top-color: var(--pd-border) !important;
  }

  #reviews .h5 {
    font-family: "Bricolage Grotesque", sans-serif;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--pd-ink);
  }

  #reviews .col-lg-4 {
    background: var(--pd-surface-subtle);
    border: 1px solid var(--pd-border);
    border-radius: 24px;
    padding: 1.75rem;
    align-self: flex-start;
  }

  #reviews .progress {
    background-color: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
  }

  #reviews .progress-bar.bg-warning {
    background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%) !important;
    border-radius: 999px;
  }

  #reviews article {
    background: var(--pd-surface);
    border: 1px solid var(--pd-border);
    border-bottom-width: 1px !important;
    border-radius: 20px;
    padding: 1.25rem 1.4rem;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
  }

  @media (max-width: 767.98px) {
    .pd-image-frame {
      max-width: 370px;
      border-radius: 22px;
    }

    .pd-image-frame img {
      padding: 1.25rem;
    }

    #reviews .col-lg-4 {
      padding: 1.35rem;
      border-radius: 20px;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .pd-btn-navy,
    .pd-btn-outline-navy,
    .pd-image-frame,
    .pd-image-frame img,
    .breadcrumb a {
      transition: none;
      transform: none !important;
    }
  }
</style>
@endpush

@section('content')
@php
    $cartRoute  = Route::has('cart.add') ? route('cart.add', $product) : null;
    $totalStock = $sizes->sum('stock');
    $firstInStock = $sizes->firstWhere(fn ($s) => $s->stock > 0);
    $pickedSize   = old('size', $firstInStock?->size);   // keep the chosen size after an error
@endphp

<div class="container py-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a  class="text-dark " href="{{ route('product.catalogue')}}">Products</a></li>
            <li class="breadcrumb-item">{{ $product->category->name }}</li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    @if (session('review_success'))
        <div class="alert alert-success" role="status">{{ session('review_success') }}</div>
    @endif

    {{-- ===== Product ===== --}}
    <div class="row g-5 g-lg-5 align-items-start">

        {{-- Product Image --}}
        <div class="col-md-6">
            <div class="pd-image-frame">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                @else
                    <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                        No image
                    </div>
                @endif
            </div>
        </div>

        {{-- Product Details --}}
        <div class="col-md-6">
            <div class="pd-details">

                <p class="text-muted mb-1">{{ $product->category->name }}</p>

                <h1 class="h2 mb-2">{{ $product->name }}</h1>

                <a href="#reviews" class="text-decoration-none text-secondary small">
                    @include('products._stars', ['value' => $average])
                    {{ $average ? number_format($average, 1) : 'No ratings yet' }}

                    @if ($reviewCount)
                        ({{ $reviewCount }} {{ Str::plural('review', $reviewCount) }})
                    @endif
                </a>

                <p class="h3 mt-3">RM {{ number_format($product->price, 2) }}</p>

                <p class="text-secondary">{{ $product->description }}</p>

                @if ($product->material)
                    <p class="small text-muted">
                        Material:
                        <span class="text-body">{{ $product->material }}</span>
                    </p>
                @endif

                <form action="{{ $cartRoute ?? '#' }}" method="POST" class="mt-4">
                    @csrf

                    @if ($errors->hasAny(['quantity', 'size']))
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first('quantity') ?: $errors->first('size') }}
                        </div>
                    @endif

                    @if ($sizes->isNotEmpty())
                        <fieldset class="mb-3">
                            <legend class="fs-6 fw-semibold">Size</legend>

                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($sizes as $stock)
                                    <input type="radio" class="btn-check"
                                        name="size" id="size{{ $stock->id }}"
                                        value="{{ $stock->size }}"
                                        autocomplete="off"
                                        @disabled($stock->stock < 1)
                                        @checked($stock->stock > 0 && $pickedSize === $stock->size)
                                        required>

                                    <label class="btn pd-btn-outline-navy"
                                        for="size{{ $stock->id }}">
                                        {{ $stock->size }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    <div class="d-flex align-items-end gap-3 mb-4">
                        <div>
                            <label for="quantity" class="form-label fw-semibold">Quantity</label>
                            <input id="quantity" type="number" name="quantity"
                                value="{{ old('quantity', 1) }}" min="1" max="10000"
                                class="form-control @error('quantity') is-invalid @enderror" style="width: 6rem;">
                        </div>

                        <span class="pb-2 {{ $totalStock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $totalStock > 0 ? 'In stock' : 'Out of stock' }}
                        </span>
                    </div>

                    <button type="submit" class="btn pd-btn-navy px-4"
                            @disabled($totalStock < 1 || ! $cartRoute)>
                        Add to cart
                    </button>
                </form>

            </div>
        </div>

    </div>

    {{-- ===== Description ===== --}}
    {{-- <section class="mt-5" style="max-width: 48rem;">
        <h2 class="h5">About this product</h2>
        <p class="text-secondary" style="white-space: pre-line;">{{ $product->description }}</p>
    </section> --}}

    {{-- ===== Reviews ===== --}}
    <section id="reviews" class="mt-5 pt-4 border-top">
        <h2 class="h5 mb-4">Customer reviews</h2>

        <div class="row g-5">

            {{-- summary + form --}}
            <div class="col-lg-4">
                <div class="d-flex align-items-end gap-2">
                    <span class="display-4 fw-semibold lh-1">{{ $average ? number_format($average, 1) : '–' }}</span>
                    <span class="text-muted pb-1">out of 5</span>
                </div>
                <div class="mt-1">@include('products._stars', ['value' => $average])</div>
                <p class="small text-muted mb-3">{{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</p>

                @foreach ([5, 4, 3, 2, 1] as $star)
                    @php
                        $n   = $breakdown[$star] ?? 0;
                        $pct = $reviewCount ? round($n / $reviewCount * 100) : 0;
                    @endphp
                    <div class="d-flex align-items-center gap-2 small mb-1">
                        <span style="width: 3.5rem;">{{ $star }} star</span>
                        <div class="progress flex-grow-1" style="height: 8px;" role="progressbar"
                             aria-label="{{ $star }} star reviews" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-warning" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="text-muted text-end" style="width: 2rem;">{{ $n }}</span>
                    </div>
                @endforeach

                <div class="mt-4">
                    @guest
                        <p class="small text-secondary">
                            <a href="{{ route('login') }}">Log in</a> to review products you've bought.
                        </p>
                    @else
                        @if (!$canReview)
                            <p class="small text-secondary">Only customers who have bought this product can review it.</p>
                        @endif
                    @endguest
                </div>
            </div>

            {{-- list --}}
            <div class="col-lg-8">
                @forelse ($reviews as $review)
                    <article class="pb-3 mb-3 {{ $loop->last ? '' : 'border-bottom' }}">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-semibold">{{ $review->reviewer_name }}</div>
                                <div class="small text-muted">
                                    @include('products._stars', ['value' => $review->rating])
                                    <span class="visually-hidden">{{ $review->rating }} out of 5</span>
                                    <time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->format('j M Y') }}</time>
                                </div>
                            </div>

                            @auth
                                @if ($review->user_id === auth()->id() || auth()->user()->role === 'admin')
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($review->user_id === auth()->id())
                                            <a href="{{ route('reviews.edit', [$product, $review]) }}"
                                            class="btn btn-link btn-sm text-primary p-0">
                                                Update
                                            </a>
                                        @endif

                                        <form action="{{ route('reviews.destroy', [$product, $review]) }}"
                                            method="POST" class="d-inline-flex align-items-center m-0" onsubmit="return confirm('Delete this review?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-link btn-sm text-danger p-0">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                        @if ($review->comment)
                            <p class="mt-2 mb-0" style="white-space: pre-line;">{{ $review->comment }}</p>
                        @endif
                    </article>
                @empty
                    <p class="text-secondary">No reviews yet. Buy this product to be the first to review it.</p>
                @endforelse

                {{ $reviews->fragment('reviews')->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
