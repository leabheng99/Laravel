@extends('backend')

@section('page_title', 'Products')

@section('page_heading', 'Product Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Products</li>
@endsection

@section('content')

@if(Session::has('product_delete'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <i class="fas fa-check-circle mr-2"></i>
    <strong>Success!</strong> {!! session('product_delete') !!}
</div>
@endif

<div class="card" id="products-table-card">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title">
            <i class="fas fa-shopping-bag mr-2" style="color: var(--primary);"></i>
            All Products
        </h3>
        @if(count($products) > 0)
            <span class="badge badge-primary ml-2">{{ count($products) }}</span>
        @endif
        <button type="button" class="btn btn-primary btn-sm ml-auto" data-toggle="modal" data-target="#createProductModal">
            <i class="fas fa-plus mr-1"></i> New Product
        </button>
    </div>

    <div class="card-body">
        @if (count($products) > 0)
        <table id="myTable" class="table table-striped" style="width:100%;">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>
                        <a href="{{url('/product/'.$product->id)}}" class="font-weight-bold" style="color: var(--text-primary); text-decoration: none;">
                            {{ $product->name }}
                        </a>
                        @if($product->description)
                            <br><small class="text-muted" style="font-size: 0.75rem;">{{ Str::limit(strip_tags($product->description), 50) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-primary">{{ optional($product->category)->name ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <span class="font-weight-bold" style="color: var(--success);">
                            ${{ number_format($product->price, 2) }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($product->image)
                            <img src="{{ asset('img/'.$product->image) }}" class="img-thumbnail" style="width:48px; height:48px; object-fit:cover; border-radius: 8px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'" alt="{{ $product->name }}">
                        @else
                            <div class="d-inline-flex align-items-center justify-content-center" style="width:48px; height:48px; border-radius:8px; background:rgba(99,102,241,0.06);">
                                <i class="fas fa-image" style="color: #cbd5e1;"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#editModal{{ $product->id }}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{ $product->id }}" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $product->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info text-white">
                                            <h5 class="modal-title" id="editModalLabel{{ $product->id }}">Edit Product</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        {{ Html::form('PUT', 'product/' . $product->id)->acceptsFiles()->open() }}
                                        <div class="modal-body text-left">
                                            <div class="form-group">
                                                <label for="name">Name</label>
                                                {{ Html::text('name', $product->name)->class('form-control')->required() }}
                                            </div>
                                            <div class="form-group">
                                                <label for="category_id">Category</label>
                                                <select name="category_id" class="form-control" required>
                                                    @foreach($categories as $id => $name)
                                                        <option value="{{ $id }}" {{ $product->category_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="price">Price ($)</label>
                                                {{ Html::text('price', $product->price)->class('form-control')->required() }}
                                            </div>
                                            <div class="form-group">
                                                <label for="image">Image (Leave blank to keep current)</label>
                                                <input type="file" name="image" class="form-control" accept="image/*">
                                                @if($product->image)
                                                    <div class="mt-2">
                                                        <img src="{{ asset('img/'.$product->image) }}" alt="Current Image" width="60" class="img-thumbnail">
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                {{ Html::textarea('description', $product->description)->class('form-control')->rows(3) }}
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-info">Save changes</button>
                                        </div>
                                        {{ Html::form()->close() }}
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $product->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $product->id }}">Delete Product</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        {{ Html::form('DELETE', 'product/' . $product->id)->open() }}
                                        <div class="modal-body text-left">
                                            <p>Are you sure you want to delete the product <strong>{{ $product->name }}</strong>?</p>
                                            <p class="text-danger"><small>This action cannot be undone.</small></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        </div>
                                        {{ Html::form()->close() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center p-5">
            <div style="width:72px;height:72px;border-radius:18px;background:rgba(99,102,241,0.08);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="fas fa-box-open fa-2x" style="color: var(--primary); opacity: 0.4;"></i>
            </div>
            <h5 style="color: var(--text-primary); font-weight: 700;">No products yet</h5>
            <p class="text-muted mb-4" style="font-size: 0.875rem;">Add your first product to get started.</p>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createProductModal">
                <i class="fas fa-plus mr-1"></i> Add Your First Product
            </button>
        </div>
        @endif
    </div>
</div>

<!-- Create Product Modal -->
<div class="modal fade" id="createProductModal" tabindex="-1" role="dialog" aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createProductModalLabel">Create New Product</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {{ Html::form('POST', '/product')->acceptsFiles()->open() }}
            <div class="modal-body text-left">
                <div class="form-group">
                    <label for="name">Name</label>
                    {{ Html::text('name', '')->class('form-control')->required() }}
                </div>
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="" disabled selected>Select a Category</option>
                        @foreach($categories as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Price ($)</label>
                    {{ Html::text('price', '')->class('form-control')->required() }}
                </div>
                <div class="form-group">
                    <label for="image">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    {{ Html::textarea('description', '')->class('form-control')->rows(3) }}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create Product</button>
            </div>
            {{ Html::form()->close() }}
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        new DataTable('#myTable', {
            responsive: true,
            pageLength: 10,
            language: {
                search: '',
                searchPlaceholder: 'Search products...',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ products',
                emptyTable: 'No products found'
            }
        });
    });
</script>
@endpush