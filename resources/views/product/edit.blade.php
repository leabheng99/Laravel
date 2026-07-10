@extends('backend')

@section('page_title', 'Edit Product')

@section('page_heading', 'Edit Product')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/product') }}">Products</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card" id="edit-product-card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2" style="color: var(--primary);"></i>
                    Edit Product
                </h3>
                <span class="badge badge-primary ml-2">{{ $product->name }}</span>
            </div>
            <div class="card-body">

                @if(Session::has('product_update'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Success!</strong> {!! session('product_update') !!}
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

                {!! Html::modelForm($product, 'PUT', route('product.update', $product->id))->acceptsFiles()->open() !!}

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
                            {!! Html::input('text', 'name', null)->class('form-control') !!}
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
                                {!! Html::input('text', 'price', null)->class('form-control') !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!-- Current Image -->
                        <div class="form-group">
                            <label>Current Image</label>
                            <div class="current-image-box" id="current-image-box">
                                @if($product->image)
                                    <img src="{{ asset('img/' . $product->image) }}" alt="{{ $product->name }}" id="current-product-img">
                                    <div class="image-overlay">
                                        <span><i class="fas fa-camera mr-1"></i> Change</span>
                                    </div>
                                @else
                                    <div class="no-image-placeholder">
                                        <i class="fas fa-image fa-2x" style="color: #cbd5e1;"></i>
                                        <p class="mb-0 mt-1" style="font-size: 0.75rem; color: var(--text-secondary);">No image</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Upload New Image <small class="text-muted">(optional)</small></label>
                    <div class="custom-file-upload" id="edit-upload-area">
                        {!! Html::file('image')->class('form-control-file')->id('edit-image-input') !!}
                        <div class="upload-placeholder" id="edit-upload-placeholder">
                            <i class="fas fa-cloud-upload-alt fa-lg mb-1" style="color: var(--primary); opacity: 0.5;"></i>
                            <p class="mb-0" style="font-size: 0.8125rem; color: var(--text-secondary);">Choose a new image</p>
                        </div>
                        <div class="upload-preview d-none" id="edit-upload-preview">
                            <img src="" alt="New Preview" id="edit-preview-img" style="max-height: 60px; border-radius: 8px;">
                            <p class="mb-0 mt-1" id="edit-preview-name" style="font-size: 0.75rem; color: var(--text-secondary);"></p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    {!! Html::label('Description:', 'description') !!}
                    {!! Html::textarea('description', null)->class('form-control')->rows(4) !!}
                </div>

                <div class="d-flex align-items-center mt-4" style="gap: 12px;">
                    {{ Html::submit('Update Product')->class('btn btn-primary') }}
                    <a class="btn btn-secondary" href="{!! url('/product') !!}">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>

                {!! Html::closeModelForm() !!}
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .current-image-box {
        width: 100px;
        height: 100px;
        border-radius: var(--card-radius);
        overflow: hidden;
        position: relative;
        border: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
    }
    .current-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .current-image-box .image-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .current-image-box:hover .image-overlay {
        opacity: 1;
    }
    .current-image-box .image-overlay span {
        color: #fff;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .no-image-placeholder {
        text-align: center;
    }
    .custom-file-upload {
        border: 2px dashed var(--border-color);
        border-radius: var(--card-radius);
        padding: 16px;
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
    document.getElementById('edit-image-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('edit-preview-img').src = evt.target.result;
                document.getElementById('edit-preview-name').textContent = file.name;
                document.getElementById('edit-upload-placeholder').classList.add('d-none');
                document.getElementById('edit-upload-preview').classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
