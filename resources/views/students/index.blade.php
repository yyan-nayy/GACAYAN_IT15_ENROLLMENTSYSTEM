<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students - Enrollment System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; line-height: 1.5; }
        body { 
            background-color: #fff; 
            color: #1b1b18; 
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            line-height: 1.5;
        }
        @media (prefers-color-scheme: dark) {
            body { background-color: #0a0a0a; color: #ededec; }
        }
        .min-h-screen { min-height: 100vh; }
        header { border-bottom: 1px solid #e3e3e0; background-color: #fff; }
        @media (prefers-color-scheme: dark) {
            header { border-bottom-color: #3e3e3a; background-color: #161615; }
        }
        .max-w-6xl { max-width: 64rem; margin-left: auto; margin-right: auto; }
        .px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
        .py-8 { padding-top: 2rem; padding-bottom: 2rem; }
        .py-12 { padding-top: 3rem; padding-bottom: 3rem; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        h1 { font-size: 1.875rem; font-weight: 500; line-height: 1.2; }
        .subtitle { color: #706f6c; margin-top: 0.25rem; font-size: 0.875rem; }
        @media (prefers-color-scheme: dark) { .subtitle { color: #a1a09a; } }
        main { max-width: 64rem; margin-left: auto; margin-right: auto; }
        .overflow-x-auto { overflow-x: auto; }
        .rounded-lg { border-radius: 0.5rem; }
        .border { border: 1px solid #e3e3e0; }
        @media (prefers-color-scheme: dark) { .border { border-color: #3e3e3a; } }
        table { width: 100%; border-collapse: collapse; }
        thead { background-color: #f9f9f7; }
        @media (prefers-color-scheme: dark) { thead { background-color: #1d1d1b; } }
        th { padding: 1rem; text-align: left; font-size: 0.875rem; font-weight: 500; color: #706f6c; }
        @media (prefers-color-scheme: dark) { th { color: #a1a09a; } }
        td { padding: 1rem; font-size: 0.875rem; border-bottom: 1px solid #e3e3e0; }
        @media (prefers-color-scheme: dark) { td { border-bottom-color: #3e3e3a; } }
        tbody tr { transition: background-color 0.15s; }
        tbody tr:hover { background-color: #fafaf8; }
        @media (prefers-color-scheme: dark) { tbody tr:hover { background-color: #1d1d1b; } }
        td:last-child { text-align: right; }
        a.btn { 
            display: inline-block;
            padding: 0.375rem 0.75rem;
            background-color: #1b1b18;
            color: #fff;
            border-radius: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: opacity 0.15s;
        }
        a.btn:hover { opacity: 0.9; }
        @media (prefers-color-scheme: dark) { a.btn { background-color: #fff; color: #1b1b18; } }
        .empty-msg { text-align: center; padding: 3rem 1.5rem; color: #706f6c; }
        @media (prefers-color-scheme: dark) { .empty-msg { color: #a1a09a; } }
    </style>
</head>
<body>
    <div class="min-h-screen">
        <header>
            <div class="max-w-6xl px-6 py-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1>Students</h1>
                        <p class="subtitle">Manage enrolled students</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="px-6 py-12">
            @if($students->isEmpty())
                <div class="empty-msg">
                    <p>No students found</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg border">
                    <table>
                        <thead>
                            <tr>
                                <th>Student Number</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>{{ $student->student_number }}</td>
                                    <td style="font-weight: 500;">{{ $student->first_name }} {{ $student->last_name }}</td>
                                    <td style="color: #706f6c;">{{ $student->email }}</td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('students.show', $student->id) }}" class="btn">View Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 2rem;">No students found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </main>
    </div>
</body>
</html>
