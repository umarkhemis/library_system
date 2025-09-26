<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;
use App\Models\Student;

class BookController extends Controller
{
    // Student view - Browse available books
    public function index()
    {
        $books = Book::with('author')->where('available_copies', '>', 0)->paginate(10);
        $student = Student::find(session('student_id'));
        return view('books.index', compact('books', 'student'));
    }

    // Admin view - All books management
    public function adminIndex()
    {
        $books = Book::with('author')->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    // Admin - Create new book form
    public function create()
    {
        $authors = Author::all();
        return view('admin.books.create', compact('authors'));
    }

    // Admin - Store new book
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|unique:books',
            'author_id' => 'required|exists:authors,id',
            'total_copies' => 'required|integer|min:1'
        ]);

        Book::create([
            'title' => $request->title,
            'isbn' => $request->isbn,
            'author_id' => $request->author_id,
            'total_copies' => $request->total_copies,
            'available_copies' => $request->total_copies
        ]);

        return redirect()->route('admin.books')->with('success', 'Book added successfully');
    }

    // Admin - Edit book form
    public function edit(Book $book)
    {
        $authors = Author::all();
        return view('admin.books.edit', compact('book', 'authors'));
    }

    // Admin - Update book
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|unique:books,isbn,' . $book->id,
            'author_id' => 'required|exists:authors,id',
            'total_copies' => 'required|integer|min:1'
        ]);

        $book->update([
            'title' => $request->title,
            'isbn' => $request->isbn,
            'author_id' => $request->author_id,
            'total_copies' => $request->total_copies,
            'available_copies' => $book->available_copies + ($request->total_copies - $book->total_copies)
        ]);

        return redirect()->route('admin.books')->with('success', 'Book updated successfully');
    }

    // Admin - Delete book
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books')->with('success', 'Book deleted successfully');
    }

    // Admin - Manage authors
    public function authors(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:authors'
            ]);

            Author::create($request->only('name', 'email'));
            return redirect()->route('admin.authors')->with('success', 'Author added successfully');
        }

        $authors = Author::withCount('books')->paginate(10);
        return view('admin.authors.index', compact('authors'));
    }
}