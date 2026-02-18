<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; color: #333; padding: 20px; }
        h1 { text-align: center; margin-bottom: 20px; color: #2c3e50; }
        table { width: 80%; margin: 0 auto; border-collapse: collapse; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #3498db; color: white; }
        tr:hover { background: #f1f1f1; }
        a { color: #3498db; text-decoration: none; }
        .view-btn { padding: 5px 10px; background: #2ecc71; color: white; border-radius: 4px; }
        .view-btn:hover { background: #27ae60; }
    </style>
</head>
<body>

<h1>Course List</h1>

<table>
    <tr>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Capacity</th>
        <th>Action</th>
    </tr>

    @forelse($courses as $course)
        <tr>
            <td>{{ $course->course_code }}</td>
            <td>{{ $course->course_name }}</td>
            <td>{{ $course->capacity }}</td>
            <td>
                <a class="view-btn" href="{{ route('courses.show', $course->id) }}">View</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" style="text-align:center;">No courses found.</td>
        </tr>
    @endforelse
</table>

</body>
</html>
