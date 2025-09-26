
@extends('layouts.app')

@section('title', 'Dashboard - Library System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
        <p class="text-muted">Welcome back, {{ $student->name }}!</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalBooks }}</h4>
                        <p class="mb-0">Total Books</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $availableBooks }}</h4>
                        <p class="mb-0">Available Books</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-book-open fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $myBorrowedBooks }}</h4>
                        <p class="mb-0">My Borrowed Books</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-hand-holding fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($activeBorrowings->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> My Active Borrowings</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Author</th>
                                <th>Borrowed Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeBorrowings as $borrowing)
                            <tr>
                                <td>{{ $borrowing->book->title }}</td>
                                <td>{{ $borrowing->book->author->name }}</td>
                                <td>{{ $borrowing->borrowed_date }}</td>
                                <td class="{{ \Carbon\Carbon::parse($borrowing->due_date)->isPast() ? 'text-danger' : '' }}">
                                    {{ $borrowing->due_date }}
                                    @if(\Carbon\Carbon::parse($borrowing->due_date)->isPast())
                                        <small>(Overdue)</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-warning">Borrowed</span>
                                </td>
                                <td>
                                    <form action="{{ route('books.return', $borrowing) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" 
                                                onclick="return confirm('Are you sure you want to return this book?')">
                                            <i class="fas fa-undo"></i> Return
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
@else
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <h5>No Active Borrowings</h5>
                <p class="text-muted">You haven't borrowed any books yet.</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    <i class="fas fa-search"></i> Browse Books
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection