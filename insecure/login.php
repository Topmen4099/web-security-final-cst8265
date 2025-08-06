<?php
?>
<!-- INSECURE LOGIN -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Insecure Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h1 class="text-center mb-4 text-danger">Insecure Login</h1>
    <form action="process_login.php" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          class="form-control"
          placeholder="Enter username"
          required
        />
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          placeholder="Enter password"
          required
        />
      </div>
      <button type="submit" class="btn btn-danger">Login</button>
    </form>
    <p class="mt-3">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>
    <a href="/index.php" class="btn btn-link mt-3">Back to Home</a>
  </div>
</body>
</html>
