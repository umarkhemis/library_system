<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Student;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function borrow(Book $book)
    {
        $student = Student::find(session('student_id'));
        
        // Check if student already has 3 books
        $activeBorrowings = Borrowing::where('student_id', $student->id)
            ->where('status', 'borrowed')
            ->count();
        
        if ($activeBorrowings >= 3) {
            return back()->with('error', 'You can only borrow maximum 3 books at a time');
        }
        
        // Check if book is available
        if ($book->available_copies <= 0) {
            return back()->with('error', 'This book is not available');
        }
        
        // Check if student already borrowed this book
        $existingBorrowing = Borrowing::where('student_id', $student->id)
            ->where('book_id', $book->id)
            ->where('status', 'borrowed')
            ->first();
        
        if ($existingBorrowing) {
            return back()->with('error', 'You have already borrowed this book');
        }
        
        // Create borrowing record
        Borrowing::create([
            'student_id' => $student->id,
            'book_id' => $book->id,
            'borrowed_date' => Carbon::today(),
            'due_date' => Carbon::today()->addWeeks(2), // 2 weeks borrowing period
            'status' => 'borrowed'
        ]);
        
        // Update book availability
        $book->decrement('available_copies');
        
        return back()->with('success', 'Book borrowed successfully! Due date: ' . Carbon::today()->addWeeks(2)->format('Y-m-d'));
    }
    
    public function return(Borrowing $borrowing)
    {
        $student = Student::find(session('student_id'));
        
        // Verify this borrowing belongs to the logged-in student
        if ($borrowing->student_id !== $student->id) {
            return back()->with('error', 'Access denied');
        }
        
        // Update borrowing record
        $borrowing->update([
            'returned_date' => Carbon::today(),
            'status' => 'returned'
        ]);
        
        // Update book availability
        $borrowing->book->increment('available_copies');
        
        return back()->with('success', 'Book returned successfully');
    }
    
    public function myBorrowings()
    {
        $student = Student::find(session('student_id'));
        
        $borrowings = Borrowing::with('book.author')
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('borrowings.index', compact('borrowings', 'student'));
    }
}
