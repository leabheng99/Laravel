@extends('layout.frontend')

@section('title', 'Home - All Products')

@section('page-title', '🛍️ Our Products')

@section('content')

{{-- Section Title & Filters --}}
<div class="d-flex justify-content-between align-items-center mb-4 mt-4">
    <h3 class="m-0 font-weight-bold" style="color: #343a40;">
        <i class="fas fa-th mr-2 text-primary"></i> Popular Products
    </h3>
    <div class="btn-group">
        <button type="button" class="btn btn-primary">All</button>
        <button type="button" class="btn btn-default">On Sale</button>
        <button type="button" class="btn btn-default">New</button>
    </div>
</div>

<p class="text-muted mb-4">Showing {{ count($products) }} products</p>

{{-- Product Grid --}}
<div class="row">

    @forelse($products as $product)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm product-card">
            
            {{-- AdminLTE Ribbon for New Products --}}
            @if($product->created_at > now()->subDays(7))
            <div class="ribbon-wrapper ribbon-lg">
                <div class="ribbon bg-success text-lg">
                    New
                </div>
            </div>
            @endif

            {{-- Product Image --}}
            <div class="text-center bg-light" style="border-radius: .25rem .25rem 0 0;">
                <img src="{{ asset('img/'.$product->image) }}" alt="{{ $product->name }}" class="card-img-top p-3 product-image" style="height: 250px; object-fit: contain;">
            </div>

            {{-- Product Info --}}
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <span class="text-muted font-weight-bold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </span>
                    <h5 class="font-weight-bold text-dark mt-2 mb-3">{{ $product->name }}</h5>
                </div>
                <h4 class="text-primary font-weight-bold m-0">${{ number_format($product->price, 2) }}</h4>
            </div>

            {{-- Action Buttons --}}
            <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                <div class="row">
                    <div class="col-12">
                        <a href="{{ url('/show/'.$product->id) }}" class="btn btn-outline-primary btn-block">
                            <i class="fas fa-eye mr-1"></i> View Options
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted my-5 py-5 bg-white shadow-sm rounded">
        <i class="fas fa-box-open text-muted mb-3" style="font-size: 4rem; opacity: 0.5;"></i>
        <h4 class="font-weight-light">No products available yet.</h4>
        <p>Please check back later.</p>
    </div>
    @endforelse

</div>{{-- /.row --}}

{{-- Load More --}}
@if(count($products) > 0)
<div class="text-center mt-4 mb-5">
    <button class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
        <i class="fas fa-arrow-down mr-2"></i> View More Products
    </button>
</div>
@endif

@endsection

@push('styles')
<style>
    /* Subtle hover effect for the standard AdminLTE card */
    .product-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .product-image {
        transition: transform 0.3s ease;
    }
    .product-card:hover .product-image {
        transform: scale(1.05);
    }
</style>
@endpush
