<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $course  = Course::findOrFail($request->course_id);

if ($student->courses->contains($course->id)) {
    return back()->with('error', 'Student already enrolled in this course.');
}


        if ($course->students()->count() >= $course->capacity) {
            return back()->with('error', 'Course capacity reached.');
        }

        $student->courses()->attach($course->id);

        return back()->with('success', 'Enrollment successful!');
    }
}
