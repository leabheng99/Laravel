@extends('backend')

@section('page_title', 'Create Category')

@section('page_heading', 'Create Category')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/category') }}">Categories</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="create-category-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-plus-circle mr-2" style="color: var(--primary);"></i>
                    Create New Category
                </h3>
            </div>
            <div class="card-body">

                @if(Session::has('category_create'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Success!</strong> {!! session('category_create') !!}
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

                {!! Html::form('POST', '/category')->open() !!}

                <div class="form-group">
                    {!! Html::label('Name:', 'name') !!}
                    {!! Html::input('text', 'name', '')->class('form-control')->placeholder('Enter category name') !!}
                </div>

                <div class="form-group">
                    {!! Html::label('Description:', 'description') !!}
                    {!! Html::textarea('description', '')->class('form-control')->rows(4)->placeholder('Enter category description') !!}
                </div>

                <div class="d-flex align-items-center mt-4" style="gap: 12px;">
                    {{ Html::submit('Create Category')->class('btn btn-primary') }}
                    <a class="btn btn-secondary" href="{{ route('category.list') }}">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>

                {!! Html::form()->close() !!}
            </div>
        </div>
    </div>
</div>

@endsection
