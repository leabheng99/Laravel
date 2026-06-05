@extends('backend')

@section('content')
    <h1>Product details</h1>
    <p><strong>Name:</strong> {{$product->name}}</p>
    <p><strong>Category:</strong> {{ optional($product->category)->name ?? 'N/A' }}</p>
    <p><strong>Price:</strong> {{$product->price}}</p>
    <p><strong>Description:</strong> {!! $product->description !!}</p>
    <p><strong>Image:</strong></p>
    @if($product->image)
        <div>
            <img src="{{ asset('img/' . $product->image) }}" style="width: 200px; height: 200px; object-fit: cover;" class="img-thumbnail" alt="{{ $product->name }}">
        </div>
    @else
        <span>No image</span>
    @endif
    <br>
    <a class="btn btn-secondary" href="{{ url('/product') }}">Back</a>
@endsection
