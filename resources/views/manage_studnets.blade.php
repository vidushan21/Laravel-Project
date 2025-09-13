<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Table with Actions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-4">

@if(session('delete'))
    <div class="alert alert-danger" role="alert">
        {{ session('delete') }}
    </div>
@endif

    <h2 class="mb-3">User List</h2>
    
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>NIC</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($data as $item)
              
              <tr>
                  <td>{{ $item->studentName }}</td>
                  <td>{{ $item->email }}</td>
                  <td>{{ $item->NIC }}</td>
                  <td>{{ $item->address }}</td>
                  <td>
                      <a href="{{ route('students.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                      <a href="/delete_students/{{$item->id}}" class="btn btn-danger btn-sm">Delete</a>
                  </td>
              </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>