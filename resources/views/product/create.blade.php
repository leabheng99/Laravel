@extends('backend')

@section('page_title', 'Create Product')

@section('page_heading', 'Create Product')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/product') }}">Products</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="create-product-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-plus-circle mr-2" style="color: var(--primary);"></i>
                    Create New Product
                </h3>
            </div>
            <div class="card-body">

                @if(Session::has('product_create'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Success!</strong> {!! session('product_create') !!}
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

                {!! Html::form('POST', '/product')->acceptsFiles()->open() !!}

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Html::label('Category:', 'category_id') !!}
                            {!! Html::select('category_id', $categories, null)->class('form-control') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Html::label('Name:', 'name') !!}
                            {!! Html::input('text', 'name', '')->class('form-control') !!}
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Html::label('Price:', 'price') !!}
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" style="border-radius: var(--input-radius) 0 0 var(--input-radius); border: 1.5px solid var(--border-color); border-right: 0; background: #f8fafc;">
                                        <i class="fas fa-dollar-sign" style="color: var(--text-secondary);"></i>
                                    </span>
                                </div>
                                {!! Html::input('text', 'price', '')->class('form-control') !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Html::label('Image:', 'image') !!}
                            <div class="custom-file-upload" id="image-upload-area">
                                {!! Html::file('image')->class('form-control-file')->id('product-image-input') !!}
                                <div class="upload-placeholder" id="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color: var(--primary); opacity: 0.5;"></i>
                                    <p class="mb-0" style="font-size: 0.8125rem; color: var(--text-secondary);">Choose a file or drag it here</p>
                                </div>
                                <div class="upload-preview d-none" id="upload-preview">
                                    <img src="" alt="Preview" id="preview-img" style="max-height: 80px; border-radius: 8px;">
                                    <p class="mb-0 mt-1" id="preview-name" style="font-size: 0.75rem; color: var(--text-secondary);"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    {!! Html::label('Description:', 'description') !!}
                    {!! Html::textarea('description', '')->class('form-control')->rows(4) !!}
                </div>

                <div class="d-flex align-items-center mt-4" style="gap: 12px;">
                    {{ Html::submit('Create Product')->class('btn btn-primary') }}
                    <a class="btn btn-secondary" href="{!! url('/product') !!}">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>

                {{ Html::form()->close() }}
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .custom-file-upload {
        border: 2px dashed var(--border-color);
        border-radius: var(--card-radius);
        padding: 20px;
        text-align: center;
        transition: all 0.25s ease;
        cursor: pointer;
        position: relative;
        background: #fafbfc;
    }
    .custom-file-upload:hover {
        border-color: var(--primary);
        background: rgba(99, 102, 241, 0.03);
    }
    .custom-file-upload input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('product-image-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('preview-img').src = evt.target.result;
                document.getElementById('preview-name').textContent = file.name;
                document.getElementById('upload-placeholder').classList.add('d-none');
                document.getElementById('upload-preview').classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
