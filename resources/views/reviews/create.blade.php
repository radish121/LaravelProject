@extends('layouts.app')

@section('title', 'Write a Review')

@push('styles')
<style>
    .review-card {
        padding: 0 1rem;
        max-width: 56rem;
        margin: 0 auto;
    }

    /* Same look as the cards on the order page */
    .soft-card {
        background: #fff;
        border: 1px solid #e3e8ef;
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(15,23,42,.05);
        padding: 2rem;
    }
    .back-link {
        color: #2f3b4f;
        font-weight: 500;
        text-decoration: none;
    }

    .back-link:hover {
        color: #364457;
    }

    .review-title {
        color: #1f2a3d;
        font-weight: 700;
    }

    .pd-btn-navy {
        --bs-btn-color:#fff;
        --bs-btn-bg:#364457;
        --bs-btn-border-color:#364457;
        --bs-btn-hover-color:#fff;
        --bs-btn-hover-bg:#2a3645;
        --bs-btn-hover-border-color:#2a3645;
    }

    .review-card .btn {
        border-radius: .6rem;
    }

    .review-card .form-control {
        border-color: #e2e6ea;
        border-radius: .75rem;
    }

    .review-product-image {
        width: 75px;
        height: 75px;
        object-fit: contain;
        background: #f1f4f8;
        border-radius: 12px;
        padding: 8px;
    }
</style>
@endpush

@section('content')
<div class="container py-5">

    <div class="review-card">

        <a href="{{ url()->previous() }}"
           class="back-link small">
            &larr; Back to my order
        </a>

        <h1 class="h2 review-title mt-4 mb-4">Write a Review</h1>

        {{-- Product summary --}}
        <div class="soft-card d-flex align-items-center gap-3 mb-4">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}"
                     alt="{{ $product->name }}"
                     class="review-product-image">
            @endif

            <div>
                <h2 class="h6 mb-1">{{ $product->name }}</h2>
                <p class="small text-muted mb-0">
                    {{ $product->category->name }}
                </p>
                <p class="small fw-semibold mb-0">
                    RM {{ number_format($product->price, 2) }}
                </p>
            </div>
        </div>

        <form class="soft-card"
            action="{{ route('reviews.store', $product) }}"
            method="POST">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">

            {{-- Rating --}}
            <fieldset class="mb-4">
                <legend class="fs-6 fw-semibold">Your rating</legend>

                <div class="d-flex flex-wrap gap-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <input type="radio"
                               class="btn-check"
                               name="rating"
                               id="rating{{ $i }}"
                               value="{{ $i }}"
                               autocomplete="off"
                               @checked((int) old('rating') === $i)
                               required>

                        <label class="btn btn-outline-warning"
                               for="rating{{ $i }}">
                            {{ $i }} ★
                        </label>
                    @endfor
                </div>

                @error('rating')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </fieldset>

            {{-- Comment --}}
            <div>
                <label for="comment" class="form-label fw-semibold">
                    Your review
                    <span class="text-muted fw-normal">(Optional)</span>
                </label>

                <textarea id="comment"
                          name="comment"
                          rows="5"
                          maxlength="1000"
                          class="form-control @error('comment') is-invalid @enderror"
                          placeholder="Share your experience with this product...">{{ old('comment') }}</textarea>

                @error('comment')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @error('review')
                <div class="alert alert-danger py-2 small mt-3 mb-0">
                    {{ $message }}
                </div>
            @enderror

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('products.show', $product) }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn pd-btn-navy">
                    Submit Review
                </button>
            </div>
        </form>

    </div>
</div>
@endsection