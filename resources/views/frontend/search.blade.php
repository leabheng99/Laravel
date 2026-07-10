@extends('layout.frontend')

@section('title', 'Search Products')

@section('content')

{{-- Beautiful Carousel --}}
<div class="mb-5 shadow overflow-hidden" style="border-radius: 18px;">
    <div id="carouselExampleDark" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carouselExampleDark" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleDark" data-slide-to="1"></li>
            <li data-target="#carouselExampleDark" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active" data-interval="5000">
                <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=1200&h=400&q=80" class="d-block w-100" alt="Super Sale" style="height: 380px; object-fit: cover; filter: brightness(0.85);">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(255, 255, 255, 0.85); border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <h4 class="text-dark font-weight-bold" style="letter-spacing: 1px;">BIGGEST SALE OF THE YEAR</h4>
                    <p class="text-dark mb-0" style="font-size: 1.1rem;">Up to 50% off on all items. Don't miss out on these amazing deals!</p>
                </div>
            </div>
            <div class="carousel-item" data-interval="4000">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&h=400&q=80" class="d-block w-100" alt="Fashion" style="height: 380px; object-fit: cover; filter: brightness(0.85);">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(255, 255, 255, 0.85); border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <h4 class="text-dark font-weight-bold" style="letter-spacing: 1px;">NEW ARRIVALS</h4>
                    <p class="text-dark mb-0" style="font-size: 1.1rem;">Explore the latest trends and upgrade your wardrobe today.</p>
                </div>
            </div>
            <div class="carousel-item" data-interval="4000">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&h=400&q=80" class="d-block w-100" alt="Electronics" style="height: 380px; object-fit: cover; filter: brightness(0.85);">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(255, 255, 255, 0.85); border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <h4 class="text-dark font-weight-bold" style="letter-spacing: 1px;">PREMIUM GADGETS</h4>
                    <p class="text-dark mb-0" style="font-size: 1.1rem;">Discover high-quality electronics designed to make your life easier.</p>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleDark" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1);"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleDark" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1);"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</div>

@if(isset($keyword) && $keyword != '')
<div class="mb-4">
    <h4 style="font-weight:600; color:#1a1a2e;">
        Search Results for: <span class="text-primary">"{{ $keyword }}"</span>
    </h4>
</div>
@endif

@if($products->count() > 0)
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
                            <i class="fas fa-eye"></i>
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
                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $products->appends(['keyword' => $keyword])->links('pagination::bootstrap-4') }}
    </div>
@else
    <div class="alert alert-warning text-center">
        No products found matching your search criteria.
    </div>
@endif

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
