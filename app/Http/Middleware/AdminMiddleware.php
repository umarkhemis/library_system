<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Models\Student;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $student = Student::find(session('student_id'));
        if (!$student || !$student->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Access denied');
        }
        return $next($request);
    }
}