<?php
// Initialize variables
$email = "";

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize user input to prevent XSS
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
}
?>
<!-- SECURE LOGIN -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4 text-success">Secure Login</h1>
        <?php if (!empty($email)): ?>
            <p class="text-success">Welcome back, <?= $email ?>!</p>
        <?php endif; ?>
        <!-- Form with action pointing to the same file -->
        <form action="process_login.php" method="post">
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>
            <button type="submit" class="btn btn-success">Login</button>
        </form>
        <p class="mt-3">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>
        <a href="/index.php" class="btn btn-link mt-3">Back to Home</a>
    </div>
</body>
</html>
