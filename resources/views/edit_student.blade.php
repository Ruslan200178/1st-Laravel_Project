<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body class="container mt-5">
    <div class="card shadow  col-md-6 mx-auto ">
        <div class="card-body">
            <h2 class="text-center mb-4">Edit Student</h2>
          <form method="POST" action="{{ route('students.update', $student->id) }}">

                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" value="{{ $student->name }}" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" value="{{ $student->email }}" class="form-control" id="email" name="email" required>
                </div>

                <button type="submit" class="btn btn-primary">Add Student</button>
                <a href="/show-student" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</body>

</html>