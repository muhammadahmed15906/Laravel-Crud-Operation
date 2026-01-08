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
  <h2 class="text center">Edit Employee Form</h2>
  <form action="/edit/{{$employes-> id}}" method="post">
    @csrf
    <div class="mb-3 mt-3">
      <label>Name:</label>
      <input type="hidden" name="_method" value="PUT">
      <input type="text" class="form-control" id="name" value="{{$employes->name}}" name="name" required>
    </div>
    <div class="mb-3 mt-3">
      <label >Email:</label>
      <input type="email" class="form-control" id="email" value="{{$employes->email}}" name="email" required>
    </div>
    <div class="mb-3 mt-3">
      <label>Designation:</label>
      <input type="text" class="form-control" id="designation" value="{{$employes->designation}}" name="designation" required>
    </div>
    <div class="mb-3 mt-3">
      <label>Salary:</label>
      <input type="text" class="form-control" id="salary" value="{{$employes->salary}}" name="salary" required>
    </div>
    
    <div class="form-check mb-3">
      <label class="form-check-label">
        <input class="form-check-input" type="checkbox" name="remember"> Remember me
      </label>
    </div>
    <button type="submit" class="btn btn-primary">Edit Employee</button>
  </form>
</div>

</body>
</html>
