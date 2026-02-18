<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; color: #333; }
        h1, h2 { color: #2c3e50; }
        .box { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 60%; margin-bottom: 30px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 10px; }
        .enroll-btn { padding: 5px 10px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .enroll-btn:hover { background: #2980b9; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { background: #2ecc71; color: white; }
        .error { background: #e74c3c; color: white; }
        a.back-link { color: #3498db; text-decoration: none; }
        a.back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h1>Student Profile</h1>

<div class="box">
    <p><strong>Student Number:</strong> {{ $student->student_number }}</p>
    <p><strong>Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
</div>

<h2>Enrolled Courses</h2>
<ul>
    @forelse($student->courses as $course)
        <li>{{ $course->course_code }} - {{ $course->course_name }}</li>
    @empty
        <li>No courses enrolled.</li>
    @endforelse
</ul>

<h2>Enroll in a Course</h2>

@if(session('error'))
    <div class="message error">{{ session('error') }}</div>
@endif

@if(session('success'))
    <div class="message success">{{ session('success') }}</div>
@endif

<ul>
    @forelse($courses as $course)
        <li>
            {{ $course->course_code }} - {{ $course->course_name }}
            <form action="{{ route('enroll', [$student->id, $course->id]) }}" method="POST" style="display:inline;">
                @csrf
                <button class="enroll-btn" type="submit">Enroll</button>
            </form>
        </li>
    @empty
        <li>No courses available to enroll.</li>
    @endforelse
</ul>

<p><a class="back-link" href="{{ route('students.index') }}">← Back to Students</a></p>

</body>
</html>
