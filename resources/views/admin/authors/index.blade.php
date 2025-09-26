
@extends('layouts.app')

@section('title', 'Manage Authors - Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-users"></i> Manage Authors</h2>
        <p class="text-muted">Add and manage book authors</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-plus"></i> Add New Author</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.authors') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Author Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" id="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email (Optional)</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" id="email" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add Author
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        @if($authors->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> All Authors</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Books Count</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($authors as $author)
                            <tr>
                                <td>{{ $author->id }}</td>
                                <td>{{ $author->name }}</td>
                                <td>{{ $author->email ?: '-' }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $author->books_count }}</span>
                                </td>
                                <td>{{ $author->created_at->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            {{ $authors->links() }}
        </div>
        @else
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-user-plus fa-3x text-muted mb-3"></i>
                <h5>No Authors Found</h5>
                <p class="text-muted">Start by adding your first author using the form on the left.</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection