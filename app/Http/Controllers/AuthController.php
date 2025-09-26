<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $student = Student::where('email', $request->email)->first();
        
        if ($student && password_verify($request->password, $student->password)) {
            session(['student_id' => $student->id]);
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students',
            'student_id' => 'required|unique:students',
            'password' => 'required|min:6'
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'student_id' => $request->student_id,
            'password' => password_hash($request->password, PASSWORD_DEFAULT)
        ]);

        return redirect()->route('login')->with('success', 'Registration successful');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}