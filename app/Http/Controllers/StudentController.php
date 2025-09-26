<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Book;
use App\Models\Borrowing;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = Student::find(session('student_id'));
        $activeBorrowings = Borrowing::with('book.author')
            ->where('student_id', $student->id)
            ->where('status', 'borrowed')
            ->get();
        
        $totalBooks = Book::count();
        $availableBooks = Book::where('available_copies', '>', 0)->count();
        $myBorrowedBooks = $activeBorrowings->count();
        
        return view('dashboard', compact('student', 'activeBorrowings', 'totalBooks', 'availableBooks', 'myBorrowedBooks'));
    }
}