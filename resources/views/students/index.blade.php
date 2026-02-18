<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; color: #333; padding: 20px; }
        h1 { text-align: center; margin-bottom: 20px; color: #2c3e50; }
        table { width: 80%; margin: 0 auto; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1); background: #fff; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #3498db; color: white; }
        tr:hover { background: #f1f1f1; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .action-link { padding: 5px 10px; background: #2ecc71; color: white; border-radius: 4px; }
        .action-link:hover { background: #27ae60; }
    </style>
</head>
<body>

<h1>Student List</h1>

<table>
    <tr>
        <th>Student Number</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    @forelse($students as $student)
        <tr>
            <td>{{ $student->student_number }}</td>
            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
            <td>{{ $student->email }}</td>
            <td>
                <a class="action-link" href="{{ route('students.show', $student->id) }}">View</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" style="text-align:center;">No students found.</td>
        </tr>
    @endforelse
</table>

</body>
</html>
