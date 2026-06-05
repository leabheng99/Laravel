@extends('backend')

@section('content')
    <h1>Create Product</h1>
    
    @if(Session::has('product_create'))
    <div class="alert alert-primary alert-dismissible">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <strong>Primary!</strong> {!! session('product_create') !!}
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
    
    <!-- Create the new Product -->
    {!! Html::form('POST', '/product')->acceptsFiles()->open() !!}
    
    {!! Html::label('Category:', 'category_id') !!}
    {!! Html::select('category_id', $categories, null)->class('form-control') !!}
    <br>
    
    {!! Html::label('Name:', 'name') !!}
    {!! Html::input('text', 'name', '')->class('form-control') !!}
    <br>
    
    {!! Html::label('Price:', 'price') !!}
    {!! Html::input('text', 'price', '')->class('form-control') !!}
    <br>
    
    {!! Html::label('Image:', 'image') !!}
    {!! Html::file('image')->class('form-control') !!}
    <br>
    
    {!! Html::label('Description:', 'description') !!}
    {!! Html::textarea('description', '')->class('form-control') !!}
    <br>    
    
    {{ Html::submit('Create')->class('btn btn-primary') }}
    <a class="btn btn-secondary" href="{!! url('/product') !!}">Back</a>

    {{ Html::form()->close() }}
@endsection
