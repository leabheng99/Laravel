@extends('backend')

@section('page_title', $product->name)

@section('page_heading', 'Product Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/product') }}">Products</a></li>
    <li class="breadcrumb-item active">{{ $product->name }}</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="product-detail-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-box mr-2" style="color: var(--primary);"></i>
                    {{ $product->name }}
                </h3>
                <div class="ml-auto d-flex" style="gap: 8px;">
                    <a href="{{ url('/product/'.$product->id.'/edit') }}" class="btn btn-sm btn-info">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <a href="{{ url('/product') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="row no-gutters">
                    <!-- Product Image -->
                    <div class="col-md-5">
                        <div class="product-image-hero" id="product-image-container">
                            @if($product->image)
                                <img src="{{ asset('img/' . $product->image) }}" alt="{{ $product->name }}" class="product-hero-img">
                            @else
                                <div class="no-image-hero">
                                    <i class="fas fa-image fa-4x" style="color: #e2e8f0;"></i>
                                    <p class="mt-2 text-muted" style="font-size: 0.875rem;">No image available</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="col-md-7">
                        <div class="product-info-panel" style="padding: 28px;">
                            <h3 class="mb-3" style="font-weight: 800; color: var(--text-primary); letter-spacing: -0.02em;">
                                {{ $product->name }}
                            </h3>

                            <div class="info-grid">
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-layer-group mr-2"></i> Category</span>
                                    <span class="info-value">
                                        <span class="badge badge-primary" style="font-size: 0.8rem; padding: 6px 14px;">
                                            {{ optional($product->category)->name ?? 'N/A' }}
                                        </span>
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-dollar-sign mr-2"></i> Price</span>
                                    <span class="info-value" style="font-size: 1.5rem; font-weight: 800; color: var(--success);">
                                        ${{ number_format($product->price, 2) }}
                                    </span>
                                </div>
                                @if($product->description)
                                <div class="info-row" style="flex-direction: column; align-items: flex-start;">
                                    <span class="info-label mb-2"><i class="fas fa-align-left mr-2"></i> Description</span>
                                    <div class="info-value description-text">
                                        {!! $product->description !!}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .product-image-hero {
        height: 100%;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        border-right: 1px solid var(--border-color);
    }
    .product-hero-img {
        width: 100%;
        height: 100%;
        min-height: 300px;
        object-fit: cover;
    }
    .no-image-hero {
        text-align: center;
        padding: 40px;
    }
    .info-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .info-row {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .info-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--text-secondary);
        min-width: 120px;
    }
    .info-value {
        color: var(--text-primary);
        font-weight: 500;
    }
    .description-text {
        font-size: 0.875rem;
        line-height: 1.7;
        color: var(--text-secondary);
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: var(--input-radius);
        width: 100%;
    }
    @media (max-width: 768px) {
        .product-image-hero {
            min-height: 200px;
            border-right: none;
            border-bottom: 1px solid var(--border-color);
        }
    }
</style>
@endpush
