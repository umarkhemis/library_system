@extends('layouts.app')

@section('title', 'Manage Books - Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="fas fa-cogs"></i> Manage Books</h2>
            <a href="{{ route('admin.books.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Add New Book
            </a>
        </div>
    </div>
</div>

@if($books->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>ISBN</th>
                                <th>Total Copies</th>
                                <th>Available</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $book)
                            <tr>
                                <td>{{ $book->id }}</td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author->name }}</td>
                                <td>{{ $book->isbn }}</td>
                                <td>{{ $book->total_copies }}</td>
                                <td>{{ $book->available_copies }}</td>
                                <td>
                                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Are you sure you want to delete this book?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        {{ $books->links() }}
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h5>No Books Found</h5>
                <p class="text-muted">Start by adding your first book to the library.</p>
                <a href="{{ route('admin.books.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add First Book
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection