<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; color: #333; }
        h1, h2 { color: #2c3e50; }
        .box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 60%; margin-bottom: 30px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 10px; }
        a.back-link { color: #3498db; text-decoration: none; }
        a.back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h1>Course Details</h1>

<div class="box">
    <p><strong>Course Code:</strong> {{ $course->course_code }}</p>
    <p><strong>Course Name:</strong> {{ $course->course_name }}</p>
    <p><strong>Capacity:</strong> {{ $course->capacity }}</p>
    <p><strong>Enrolled Students:</strong> {{ $course->students->count() }}</p>
</div>

<h2>Students Enrolled</h2>
<ul>
    @forelse($course->students as $student)
        <li>{{ $student->student_number }} - {{ $student->first_name }} {{ $student->last_name }}</li>
    @empty
        <li>No students enrolled.</li>
    @endforelse
</ul>

<p><a class="back-link" href="{{ route('courses.index') }}">← Back to Courses</a></p>

</body>
</html>
