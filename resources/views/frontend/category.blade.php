@extends('layout.frontend')

@section('title', 'Browse by Category')

@section('page-title', '📁 Browse by Category')
@section('page-subtitle', 'Find products from your favorite categories')

@section('content')

<div class="row mt-4">
    {{-- Sidebar: Category List --}}
    <div class="col-12 col-md-3 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-primary text-white text-center" style="border-radius: 12px 12px 0 0;">
                <h5 class="m-0 font-weight-bold"><i class="fas fa-list-ul mr-2"></i> Categories</h5>
            </div>
            <div class="list-group list-group-flush" style="border-radius: 0 0 12px 12px;">
                @foreach($categories as $category)
                    <a href="{{ url('/frontend/'.$category->id) }}" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $current_category_id == $category->id ? 'active' : '' }}"
                       style="{{ $current_category_id == $category->id ? 'background-color: #3d5a99; border-color: #3d5a99;' : '' }}">
                        {{ $category->name }}
                        <i class="fas fa-chevron-right" style="font-size: 0.8rem; opacity: 0.7;"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Main Content: Products --}}
    <div class="col-12 col-md-9">
        @if($products->count() > 0)
            <div class="row g-4" id="product-grid">
                @foreach($products as $product)
                <div class="col-12 col-sm-6 col-xl-4 mb-4 product-item">
                    <div class="card h-100 product-card shadow-sm">
                        <div class="position-relative overflow-hidden" style="border-radius: 12px 12px 0 0;">
                            <img class="card-img-top product-img" src="{{ asset('img/'.$product->image) }}"
                                 alt="{{ $product->name }}" style="height:220px; object-fit:cover; transition:transform 0.4s;">
                            <div class="product-overlay">
                                <a href="{{ url('/show/'.$product->id) }}" class="btn btn-light btn-sm rounded-circle" title="Quick View">
                                    <i class="fas fa-eye text-primary"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-4 text-center">
                            @foreach($categories as $cat)
                                @if($cat->id == $product->category_id)
                                    <span class="product-category text-muted small text-uppercase font-weight-bold">{{ $cat->name }}</span>
                                @endif
                            @endforeach
                            <h5 class="product-title mt-2 font-weight-bold text-dark">{{ $product->name }}</h5>
                            <p class="text-muted small mb-3">{{ Str::limit($product->description, 50) }}</p>
                            <h4 class="product-price text-primary font-weight-bold">${{ number_format($product->price, 2) }}</h4>
                        </div>
                        <div class="card-footer border-0 bg-transparent p-3 pt-0">
                            <a href="#" class="btn btn-product btn-block rounded-pill">
                                <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-5 mb-5">
                {{ $products->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="alert alert-info shadow-sm text-center p-5 rounded" style="border: 1px dashed #17a2b8;">
                <i class="fas fa-box-open mb-3 text-info" style="font-size: 3rem;"></i>
                <h4>No Products Found!</h4>
                <p class="mb-0">There are currently no products available in this category.</p>
            </div>
        @endif
    </div>
</div>

@endsection

@push('styles')
<style>
    /* ====== PRODUCT CARDS ====== */
    .product-card {
        border: none;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }

    .product-card:hover .product-img {
        transform: scale(1.08);
    }

    .product-overlay {
        position: absolute;
        top: 15px;
        right: 15px;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    .btn-product {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: #fff;
        border: none;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-product:hover {
        background: linear-gradient(135deg, #28a745, #218838);
        color: #fff;
        box-shadow: 0 5px 15px rgba(40,167,69,0.4);
    }
</style>
@endpush
