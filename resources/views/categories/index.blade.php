@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="page-header">
    <h1>Categories</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal"><i class="bi bi-plus-lg me-1"></i> Add Category</button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td class="fw-bold">{{ $cat->category_name }}</td>
                        <td>{{ Str::limit($cat->description, 50) }}</td>
                        <td><span class="badge bg-info">{{ $cat->products_count }}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}"><i class="bi bi-pencil"></i></button>
                            <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <form action="{{ route('categories.update', $cat) }}" method="POST">@csrf @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="category_name" class="form-control" value="{{ $cat->category_name }}" required></div>
                                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ $cat->description }}</textarea></div>
                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
                            </form>
                        </div></div>
                    </div>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No categories</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $categories->links() }}</div>

{{-- Add Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form action="{{ route('categories.store') }}" method="POST">@csrf
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="category_name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
        </form>
    </div></div>
</div>
@endsection
