<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3">
  <h1 class="text-center">Employees Table Data</h2>          
  <table class="table table-dark table-striped">
    <thead>
      <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Designation</th>
        <th>Salary</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach($employes as $emp)
      <tr>
        <td>{{$emp->id}}</td>
        <td>{{$emp->name}}</td>
        <td>{{$emp->email}}</td>
        <td>{{$emp->designation}}</td>
        <td>{{$emp->salary}}</td>
      <td>
        <a href="{{ 'delete/'.$emp->id }}" class="btn btn-danger btn-sm">Delete</a>
        <a href="{{ 'edit/'.$emp->id }}" class="btn btn-primary btn-sm">Update</a>
        </td>
      </tr>
        @endforeach
    </tbody>
    <a href="/add" class="btn btn-primary text-center" >Add</a>
  </table>
</div>

</body>
</html>
