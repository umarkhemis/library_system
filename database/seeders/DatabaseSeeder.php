<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Author;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Creating a sample admin user
        Student::create([
            'name' => 'Admin User',
            'email' => 'admin@library.com',
            'student_id' => 'ADMIN001',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'is_admin' => true
        ]);

        Student::create([
            'name' => 'Admin User2',
            'email' => 'admin2@library.com',
            'student_id' => 'ADMIN003',
            'password' => password_hash('admin@123', PASSWORD_DEFAULT),
            'is_admin' => true
        ]);

        

        // Creating sample authors
        $authors = [
            ['name' => 'William Shakespeare', 'email' => null],
            ['name' => 'Jane Austen', 'email' => null],
            ['name' => 'Charles Dickens', 'email' => null],
            ['name' => 'Mark Twain', 'email' => null],
            ['name' => 'Ernest Hemingway', 'email' => null]
        ];

        foreach($authors as $author) {
            Author::create($author);
        }

        // Creating sample books
        $books = [
            ['title' => 'Romeo and Juliet', 'isbn' => '978-0-521-61974-2', 'author_id' => 1, 'total_copies' => 5, 'available_copies' => 5],
            ['title' => 'Pride and Prejudice', 'isbn' => '978-0-14-143951-8', 'author_id' => 2, 'total_copies' => 3, 'available_copies' => 3],
            ['title' => 'Great Expectations', 'isbn' => '978-0-14-143956-3', 'author_id' => 3, 'total_copies' => 4, 'available_copies' => 4],
            ['title' => 'Adventures of Huckleberry Finn', 'isbn' => '978-0-14-243717-4', 'author_id' => 4, 'total_copies' => 2, 'available_copies' => 2],
            ['title' => 'The Old Man and the Sea', 'isbn' => '978-0-684-80122-3', 'author_id' => 5, 'total_copies' => 3, 'available_copies' => 3]
        ];

        foreach($books as $book) {
            Book::create($book);
        }
    }
}