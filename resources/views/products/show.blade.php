@extends('layouts.app')

@section('title', $product->name)

@push('styles')
<style>
  .pd-btn-navy {
    --bs-btn-color:#fff; --bs-btn-bg:#364457; --bs-btn-border-color:#364457;
    --bs-btn-hover-color:#fff; --bs-btn-hover-bg:#2a3645; --bs-btn-hover-border-color:#2a3645;
    --bs-btn-active-color:#fff; --bs-btn-active-bg:#2a3645; --bs-btn-active-border-color:#2a3645;
    --bs-btn-disabled-color:#fff; --bs-btn-disabled-bg:#364457; --bs-btn-disabled-border-color:#364457;
  }
  .pd-btn-outline-navy {
    --bs-btn-color:#364457; --bs-btn-border-color:#364457;
    --bs-btn-hover-color:#fff; --bs-btn-hover-bg:#364457; --bs-btn-hover-border-color:#364457;
    --bs-btn-active-color:#fff; --bs-btn-active-bg:#364457; --bs-btn-active-border-color:#364457;
    --bs-btn-disabled-color:#adb5bd; --bs-btn-disabled-border-color:#dee2e6;
  }
  .pd-pills .nav-link { color:#364457; }
  .pd-pills .nav-link.active { background:#364457; color:#fff; }
  .pd-link { color:#364457; font-weight:600; }

    /* Product image */
    .pd-image-frame {
        width: 100%;
        max-width: 480px;
        aspect-ratio: 1 / 1;
        background-color: #f0eeee;
        border-radius: 12px;
        overflow: hidden;
        margin: 0 auto;
    }

    .pd-image-frame img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 4rem;
    }

    /* Product details */
    .pd-details {
        height: 100%;
    }

    @media (max-width: 767.98px) {
        .pd-image-frame {
            max-width: 370px;
        }

        .pd-image-frame img {
            padding: 1rem;
        }
    }
</style>
@endpush


@section('content')
@php
    $cartRoute  = Route::has('cart.add') ? route('cart.add', $product) : null;
    $totalStock = $sizes->sum('stock');
    $firstInStock = $sizes->firstWhere(fn ($s) => $s->stock > 0);
@endphp

<div class="container py-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a  class="text-dark text-decoration-none fw-bold" href="{{ route('product.catalogue')}}">Products</a></li>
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
                                        @checked($firstInStock && $firstInStock->id === $stock->id)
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
                                value="1" min="1" max="10"
                                class="form-control" style="width: 6rem;">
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
                        @if ($canReview)
                            <form action="{{ route('reviews.store', $product) }}" method="POST">
                                @csrf
                                <h3 class="h6">{{ $myReview ? 'Edit your review' : 'Write a review' }}</h3>

                                @error('review') <div class="alert alert-danger py-2 small">{{ $message }}</div> @enderror

                                <fieldset class="mb-3">
                                    <legend class="fs-6">Rating</legend>
                                    <div class="d-flex flex-wrap gap-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <input type="radio" class="btn-check" name="rating" id="rating{{ $i }}"
                                                   value="{{ $i }}" autocomplete="off"
                                                   @checked((int) old('rating', $myReview?->rating) === $i) required>
                                            <label class="btn btn-outline-warning btn-sm" for="rating{{ $i }}">{{ $i }} ★</label>
                                        @endfor
                                    </div>
                                    @error('rating') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </fieldset>

                                <div class="mb-3">
                                    <label for="comment" class="form-label">Comment (optional)</label>
                                    <textarea id="comment" name="comment" rows="4" maxlength="1000"
                                              class="form-control @error('comment') is-invalid @enderror"
                                              placeholder="How is the fit and quality?">{{ old('comment', $myReview?->comment) }}</textarea>
                                    @error('comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <button type="submit" class="btn pd-btn-navy">{{ $myReview ? 'Update review' : 'Post review' }}</button>
                            </form>
                        @else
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
                                    <form action="{{ route('reviews.destroy', [$product, $review]) }}" method="POST"
                                          onsubmit="return confirm('Delete this review?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-link btn-sm text-danger p-0">Delete</button>
                                    </form>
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
