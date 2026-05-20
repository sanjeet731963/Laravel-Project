<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('school')->paginate(10);
        return view('dashboard.students', compact('students'));
    }
}
