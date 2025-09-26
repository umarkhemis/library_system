
@extends('layouts.app')

@section('title', 'Browse Books - Library System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-search"></i> Browse Available Books</h2>
        <p class="text-muted">You can borrow up to 3 books at a time</p>
    </div>
</div>

<div class="row">
    @foreach($books as $book)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $book->title }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">by {{ $book->author->name }}</h6>
                <p class="card-text">
                    <small class="text-muted">ISBN: {{ $book->isbn }}</small><br>
                    <small class="text-success">Available: {{ $book->available_copies }} copies</small>
                </p>
            </div>
            <div class="card-footer">
                @php
                    $activeBorrowings = \App\Models\Borrowing::where('student_id', $student->id)
                        ->where('status', 'borrowed')
                        ->count();
                    $alreadyBorrowed = \App\Models\Borrowing::where('student_id', $student->id)
                        ->where('book_id', $book->id)
                        ->where('status', 'borrowed')
                        ->exists();
                @endphp
                
                @if($alreadyBorrowed)
                    <button class="btn btn-secondary btn-sm" disabled>
                        <i class="fas fa-check"></i> Already Borrowed
                    </button>
                @elseif($activeBorrowings >= 3)
                    <button class="btn btn-warning btn-sm" disabled>
                        <i class="fas fa-exclamation-triangle"></i> Borrowing Limit Reached
                    </button>
                @else
                    <form action="{{ route('books.borrow', $book) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm" 
                                onclick="return confirm('Are you sure you want to borrow this book?')">
                            <i class="fas fa-hand-holding"></i> Borrow Book
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row">
    <div class="col-12">
        {{ $books->links() }}
    </div>
</div>

@if($books->count() == 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-sad-tear fa-3x text-muted mb-3"></i>
                <h5>No Books Available</h5>
                <p class="text-muted">All books are currently borrowed. Please check back later.</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection