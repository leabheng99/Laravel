@extends('backend')

@section('page_title', 'Edit Category')

@section('page_heading', 'Edit Category')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/category') }}">Categories</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="edit-category-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2" style="color: var(--primary);"></i>
                    Edit Category
                </h3>
                <span class="badge badge-primary ml-2">{{ $category->name }}</span>
            </div>
            <div class="card-body">

                @if(Session::has('category_update'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Success!</strong> {!! session('category_update') !!}
                </div>
                @endif

                @if (count($errors) > 0)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                        <li>{!! $error !!}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {!! Html::modelForm($category, 'PUT', route('category.update', $category->id))->open() !!}

                <div class="form-group">
                    {!! Html::label('Name:', 'name') !!}
                    {!! Html::input('text', 'name', null)->class('form-control')->placeholder('Enter category name') !!}
                </div>

                <div class="form-group">
                    {!! Html::label('Description:', 'description') !!}
                    {!! Html::textarea('description', null)->class('form-control')->rows(4)->placeholder('Enter category description') !!}
                </div>

                <div class="d-flex align-items-center mt-4" style="gap: 12px;">
                    {{ Html::submit('Update Category')->class('btn btn-primary') }}
                    <a class="btn btn-secondary" href="{{ route('category.list') }}">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>

                {!! Html::closeModelForm() !!}
            </div>
        </div>
    </div>
</div>

@endsection
