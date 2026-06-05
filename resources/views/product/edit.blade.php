@extends('backend')

@section('content')
    <h1>Edit Product</h1>

    @if(Session::has('product_update'))
    <div class="alert alert-primary alert-dismissible">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <strong>Primary!</strong> {!! session('product_update') !!}
    </div>
    @endif
    
    @if (count($errors) > 0)
    <!-- Form Error List -->
    <div class="alert alert-danger">
        <strong>Something is Wrong</strong>
        <br><br>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{!! $error !!}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {!! Html::modelForm($product, 'PUT', route('product.update', $product->id))->acceptsFiles()->open() !!}

    {!! Html::label('Category:', 'category_id') !!}
    {!! Html::select('category_id', $categories, null)->class('form-control') !!}
    <br>

    {!! Html::label('Name:', 'name') !!}
    {!! Html::input('text', 'name', null)->class('form-control') !!}
    <br>

    {!! Html::label('Price:', 'price') !!}
    {!! Html::input('text', 'price', null)->class('form-control') !!}
    <br>

    {!! Html::label('Current Image:', 'current_image') !!}
    <br>
    @if($product->image)
        <img src="{{ asset('img/' . $product->image) }}" style="width: 100px; height: 100px; object-fit: cover;" class="img-thumbnail" alt="{{ $product->name }}">
    @else
        <span>No image</span>
    @endif
    <br><br>

    {!! Html::label('New Image:', 'image') !!}
    {!! Html::file('image')->class('form-control') !!}
    <br>

    {!! Html::label('Description:', 'description') !!}
    {!! Html::textarea('description', null)->class('form-control') !!}
    <br>    

    {{ Html::submit('Update')->class('btn btn-primary') }}
    <a class="btn btn-secondary" href="{!! url('/product') !!}">Back</a>

    {!! Html::closeModelForm() !!}
@endsection
