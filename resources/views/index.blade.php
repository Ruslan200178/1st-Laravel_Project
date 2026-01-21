<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Crud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body text-center">
                <h1>Welcome to Student CRUD Application</h1>

                <p class="h5 mt-4">Click the button below to manage students</p>

                <a href="/add-student" class="btn btn-primary mt-3">
                    Add Student
                </a>
                <a href="{{ route('show_student') }}" class="btn btn-secondary mt-3">
                    View All Students</a>
            </div>
        </div>
    </div>
</body>
</html>
