<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>


<body class="bg-white vh-100 d-flex align-items-center justify-content-center">

  <div class="container" style="max-width: 450px;">
    
    <div class="row mb-4">
      <div class="col-8 offset-4 text-primary fw-bold d-flex align-items-center justify-content-start display-4">
        <span class="me-2">LOGIN</span>
        <i class="bi bi-box-arrow-in-right"></i>
      </div>
    </div>

    <form action="../actions/login.php" method="post">
      <div class="row mb-3 align-items-center">
        <label for="username" class="col-4 text-start text-secondary fw-semibold">Username</label>
        <div class="col-8">
          <input type="text" name="username" id="username" class="form-control border-secondary-subtle rounded-1 text-muted py-2" placeholder="Username" required>
        </div>
      </div>

      <div class="row mb-4 align-items-center">
        <label for="password" class="col-4 text-start text-secondary fw-semibold">Password</label>
        <div class="col-8">
          <input type="password" id="password" name="password" class="form-control border-secondary-subtle rounded-1 text-muted py-2" placeholder="Password" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-8 offset-4">
          <button type="submit" class="btn btn-primary w-100 rounded-1 py-2 fw-semibold">Login</button>
        </div>
      </div>

      <div class="row">
        <div class="col-8 offset-4 text-center">
          <a href="registration.php" class="btn btn-danger btn-sm rounded-1 px-3 py-1 fw-semibold">Create an Account</a>
        </div>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  
</body>
</html>