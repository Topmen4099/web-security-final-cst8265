<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Insecure Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h1 class="text-danger text-center">Insecure Registration</h1>
    <form action="process_register.php" method="POST">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required />
      </div>
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required />
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required />
      </div>
      <button type="submit" class="btn btn-danger">Register</button>
    </form>
    <p class="mt-3">
      Already have an account?
      <a href="login.php" class="text-decoration-none">Login</a>
    </p>
    <a href="/index.php" class="btn btn-link mt-2">Back to Home</a>
  </div>
</body>
</html>
