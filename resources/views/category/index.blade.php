@extends('backend')

@section('page_title', 'Categories')

@section('page_heading', 'Category Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Categories</li>
@endsection

@section('content')

@if(Session::has('category_delete'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <i class="fas fa-check-circle mr-2"></i>
    <strong>Success!</strong> {!! session('category_delete') !!}
</div>
@endif

<div class="card" id="categories-table-card">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title">
            <i class="fas fa-layer-group mr-2" style="color: var(--primary);"></i>
            All Categories
        </h3>
        @if(count($categories) > 0)
            <span class="badge badge-primary ml-2">{{ count($categories) }}</span>
        @endif
        <button type="button" class="btn btn-primary btn-sm ml-auto" data-toggle="modal" data-target="#createCategoryModal">
            <i class="fas fa-plus mr-1"></i> New Category
        </button>
    </div>
    <div class="card-body">
        @if (count($categories) > 0)
        <table class="table table-striped" id="categories-table">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th style="width: 70px;">Products</th>
                    <th style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td>
                        <span class="badge badge-secondary" style="font-size: 0.8rem;">{{ $category->id }}</span>
                    </td>
                    <td>
                        <a href="{{ url('/category/' . $category->id) }}" class="font-weight-bold" style="color: var(--text-primary); text-decoration: none;">
                            <i class="fas fa-tag mr-1" style="color: var(--primary); opacity: 0.5; font-size: 0.75rem;"></i>
                            {{ $category->name }}
                        </a>
                    </td>
                    <td>
                        <span class="text-muted" style="font-size: 0.8125rem;">
                            {{ Str::limit($category->description, 50) ?? '—' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-primary">{{ $category->products_count ?? $category->products->count() }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#editModal{{ $category->id }}" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{ $category->id }}" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $category->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info text-white">
                                            <h5 class="modal-title" id="editModalLabel{{ $category->id }}">Edit Category</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        {{ Html::form('PUT', 'category/' . $category->id)->open() }}
                                        <div class="modal-body text-left">
                                            <div class="form-group">
                                                <label for="name">Name</label>
                                                {{ Html::text('name', $category->name)->class('form-control')->required() }}
                                            </div>
                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                {{ Html::textarea('description', $category->description)->class('form-control')->rows(3) }}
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
                            <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $category->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $category->id }}">Delete Category</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        {{ Html::form('DELETE', 'category/' . $category->id)->open() }}
                                        <div class="modal-body text-left">
                                            <p>Are you sure you want to delete the category <strong>{{ $category->name }}</strong>?</p>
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
                <i class="fas fa-layer-group fa-2x" style="color: var(--primary); opacity: 0.4;"></i>
            </div>
            <h5 style="color: var(--text-primary); font-weight: 700;">No categories yet</h5>
            <p class="text-muted mb-4" style="font-size: 0.875rem;">Add your first category to organize products.</p>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createCategoryModal">
                <i class="fas fa-plus mr-1"></i> Add Your First Category
            </button>
        </div>
        @endif
    </div>
</div>

<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" role="dialog" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createCategoryModalLabel">Create New Category</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {{ Html::form('POST', '/category')->open() }}
            <div class="modal-body text-left">
                <div class="form-group">
                    <label for="name">Name</label>
                    {{ Html::text('name', '')->class('form-control')->required() }}
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    {{ Html::textarea('description', '')->class('form-control')->rows(3) }}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create Category</button>
            </div>
            {{ Html::form()->close() }}
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        new DataTable('#categories-table', {
            responsive: true,
            pageLength: 10,
            language: {
                search: '',
                searchPlaceholder: 'Search categories...',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ categories',
                emptyTable: 'No categories found'
            }
        });
    });
</script>
@endpush
