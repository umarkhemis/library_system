
@extends('layouts.app')

@section('title', 'My Borrowings - Library System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-history"></i> My Borrowing History</h2>
        <p class="text-muted">Complete history of all your book borrowings</p>
    </div>
</div>

@if($borrowings->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Author</th>
                                <th>Borrowed Date</th>
                                <th>Due Date</th>
                                <th>Returned Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowings as $borrowing)
                            <tr>
                                <td>{{ $borrowing->book->title }}</td>
                                <td>{{ $borrowing->book->author->name }}</td>
                                <td>{{ $borrowing->borrowed_date }}</td>
                                <td class="{{ $borrowing->status == 'borrowed' && \Carbon\Carbon::parse($borrowing->due_date)->isPast() ? 'text-danger' : '' }}">
                                    {{ $borrowing->due_date }}
                                    @if($borrowing->status == 'borrowed' && \Carbon\Carbon::parse($borrowing->due_date)->isPast())
                                        <small>(Overdue)</small>
                                    @endif
                                </td>
                                <td>{{ $borrowing->returned_date ?: '-' }}</td>
                                <td>
                                    @if($borrowing->status == 'borrowed')
                                        <span class="badge bg-warning">Borrowed</span>
                                    @else
                                        <span class="badge bg-success">Returned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrowing->status == 'borrowed')
                                        <form action="{{ route('books.return', $borrowing) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" 
                                                    onclick="return confirm('Are you sure you want to return this book?')">
                                                <i class="fas fa-undo"></i> Return
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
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
        {{ $borrowings->links() }}
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <h5>No Borrowing History</h5>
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