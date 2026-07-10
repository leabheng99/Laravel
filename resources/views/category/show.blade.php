@extends('backend')

@section('page_title', $category->name)

@section('page_heading', 'Category Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/category') }}">Categories</a></li>
    <li class="breadcrumb-item active">{{ $category->name }}</li>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-5">
        <div class="card" id="category-detail-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-layer-group mr-2" style="color: var(--primary);"></i>
                    {{ $category->name }}
                </h3>
                <div class="ml-auto d-flex" style="gap: 8px;">
                    <a href="{{ url('/category/'.$category->id.'/edit') }}" class="btn btn-sm btn-info">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <a href="{{ url('/category') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-gradient);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-tag fa-lg" style="color:#fff;"></i>
                    </div>
                    <div class="ml-3">
                        <h4 class="mb-1" style="font-weight: 800; color: var(--text-primary);">{{ $category->name }}</h4>
                        <span class="badge badge-primary">
                            <i class="fas fa-box mr-1"></i> {{ $category->products_count ?? $category->products->count() }} products
                        </span>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-hashtag mr-2"></i> ID</span>
                        <span class="info-value">{{ $category->id }}</span>
                    </div>
                    @if($category->description)
                    <div class="info-row" style="flex-direction: column; align-items: flex-start;">
                        <span class="info-label mb-2"><i class="fas fa-align-left mr-2"></i> Description</span>
                        <div class="info-value description-text">
                            {{ $category->description }}
                        </div>
                    </div>
                    @endif
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-calendar-alt mr-2"></i> Created</span>
                        <span class="info-value">{{ $category->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-clock mr-2"></i> Updated</span>
                        <span class="info-value">{{ $category->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card" id="category-products-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-box mr-2" style="color: var(--primary);"></i>
                    Products in "{{ $category->name }}"
                </h3>
                <span class="badge badge-primary ml-2">{{ $category->products->count() }}</span>
                <a href="{{ url('/product/create') }}" class="btn btn-sm btn-primary ml-auto">
                    <i class="fas fa-plus mr-1"></i> Add Product
                </a>
            </div>
            <div class="card-body p-0">
                @if($category->products->count() > 0)
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th style="width: 80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->image)
                                        <img src="{{ asset('img/'.$product->image) }}" class="img-thumbnail mr-3" style="width:36px; height:36px; object-fit:cover;" alt="{{ $product->name }}">
                                    @else
                                        <div class="mr-3 d-flex align-items-center justify-content-center" style="width:36px; height:36px; border-radius:8px; background:rgba(99,102,241,0.06);">
                                            <i class="fas fa-box" style="color: #cbd5e1;"></i>
                                        </div>
                                    @endif
                                    <a href="{{ url('/product/'.$product->id) }}" class="font-weight-bold" style="color: var(--text-primary);">
                                        {{ $product->name }}
                                    </a>
                                </div>
                            </td>
                            <td class="font-weight-bold" style="color: var(--success);">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <td>
                                <a href="{{ url('/product/'.$product->id.'/edit') }}" class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="text-center p-5">
                    <div style="width:64px;height:64px;border-radius:16px;background:rgba(99,102,241,0.08);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                        <i class="fas fa-box-open fa-2x" style="color: var(--primary); opacity: 0.4;"></i>
                    </div>
                    <h5 style="color: var(--text-primary); font-weight: 700;">No products in this category</h5>
                    <p class="text-muted mb-4" style="font-size: 0.875rem;">Add a product to this category to see it here.</p>
                    <a href="{{ url('/product/create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Product
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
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
</style>
@endpush
