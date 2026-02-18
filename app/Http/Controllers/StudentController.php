<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function show($id)
    {
        $student = Student::with('courses')->findOrFail($id);
        $courses = Course::all();

        return view('students.show', compact('student', 'courses'));
    }
}


