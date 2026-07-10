@extends('layout.frontend')

@section('title', 'Product List')

@section('page-title', '🛍️ Product List')
@section('page-subtitle', 'All our products')

@section('content')

{{-- Section Title --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 style="font-weight:700; color:#1a1a2e; font-size:1.5rem; margin:0;">
            <i class="bi bi-grid-3x3-gap-fill me-2" style="color:#3d5a99;"></i>Products
        </h2>
    </div>
</div>

{{-- Product Grid --}}
<div class="row g-4" id="product-grid">

    @foreach($products as $product)
    <div class="col-12 col-sm-6 col-md-4 col-xl-3 product-item">
        <div class="card h-100 product-card" id="product-card-{{ $product->id }}">
            <div class="position-relative overflow-hidden" style="border-radius:10px 10px 0 0;">
                <img class="card-img-top product-img" src="{{ asset('img/'.$product->image) }}"
                     alt="{{ $product->name }}" style="height:200px; object-fit:cover; transition:transform 0.4s;">
                <div class="product-overlay">
                    <a href="{{ url('/show/'.$product->id) }}" class="btn btn-light btn-sm rounded-circle" title="Quick View">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-3 text-center">
                <span class="product-category">{{ $product->category->name ?? 'Category' }}</span>
                <h5 class="product-title">{{ $product->name }}</h5>
                <p class="text-muted small">{{ Str::limit($product->description, 50) }}</p>
                <div class="product-price">${{ number_format($product->price, 2) }}</div>
            </div>
            <div class="card-footer border-0 bg-transparent p-3 pt-0">
                <a href="#" class="btn btn-product w-100">
                    <i class="bi bi-cart-plus me-1"></i>Add to Cart
                </a>
            </div>
        </div>
    </div>
    @endforeach

</div>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-5">
    {{ $products->links('pagination::bootstrap-5') }}
</div>

@endsection

@push('styles')
<style>
    /* ====== PRODUCT CARDS ====== */
    .product-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(61,90,153,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 35px rgba(61,90,153,0.18);
    }

    .product-card:hover .product-img {
        transform: scale(1.06);
    }

    .product-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    /* Text */
    .product-category {
        font-size: 0.75rem;
        color: #3d5a99;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 5px;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 6px;
    }

    .product-price {
        font-size: 1rem;
        font-weight: 700;
        color: #3d5a99;
    }

    /* Button */
    .btn-product {
        background: linear-gradient(135deg, #3d5a99, #2c4175);
        color: #fff;
        border: none;
        border-radius: 25px;
        padding: 8px 20px;
        font-size: 0.88rem;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-product:hover {
        background: linear-gradient(135deg, #e8a020, #c77f0a);
        color: #fff;
        transform: scale(1.03);
        box-shadow: 0 4px 14px rgba(232,160,32,0.4);
    }
</style>
@endpush
