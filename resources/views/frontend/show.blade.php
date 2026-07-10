@extends('layout.frontend')

@section('title', $product->name)

@section('page-title', '🔍 Details')
@section('page-subtitle', $product->name)

@section('content')

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
    <div class="row g-0">
        <div class="col-md-6 text-center bg-light p-4 d-flex align-items-center justify-content-center">
            <img src="{{ asset('img/'.$product->image) }}" class="img-fluid rounded-3" alt="{{ $product->name }}" style="max-height: 400px; object-fit: contain;">
        </div>
        <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center">
            <span class="text-uppercase text-muted fw-bold mb-2" style="font-size: 0.85rem; letter-spacing: 1px;">
                {{ $product->category->name ?? 'Category' }}
            </span>
            
            <h1 class="display-6 fw-bold mb-3" style="color: #1a1a2e;">{{ $product->name }}</h1>
            
            <div class="mb-4">
                <span class="fs-3 fw-bold text-danger">${{ number_format($product->price, 2) }}</span>
            </div>
            
            <p class="lead text-muted mb-4" style="font-size: 1.1rem; line-height: 1.6;">
                {{ $product->description }}
            </p>
            
            <div class="d-flex align-items-center gap-3 mt-auto">
                <div class="input-group" style="width: 130px;">
                    <button class="btn btn-outline-secondary" type="button" id="btn-minus" onclick="document.getElementById('qty').stepDown()">-</button>
                    <input type="number" class="form-control text-center" id="qty" value="1" min="1">
                    <button class="btn btn-outline-secondary" type="button" id="btn-plus" onclick="document.getElementById('qty').stepUp()">+</button>
                </div>
                
                <button class="btn btn-primary btn-lg flex-grow-1" style="background: linear-gradient(135deg, #3d5a99, #2c4175); border: none; border-radius: 8px;">
                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
