<?php
// Password:
$conn = new mysqli("127.0.0.1", "root", "CST8250!", "insecure_banking_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

// Dangerous (intentionally for testing)
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insecure Login Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4 text-danger">Insecure Login Result</h1>

        <div class="mb-3">
            <p><strong>Executed SQL:</strong> <code><?= htmlspecialchars($sql) ?></code></p>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="alert alert-success">
                ✅ Insecure login successful! Welcome, <strong><?= htmlspecialchars($username) ?></strong>
            </div>
            <div class="d-flex gap-2">
                <a href="deposit.php?username=<?= urlencode($username) ?>" class="btn btn-primary">Deposit</a>
                <a href="etransfer.php?username=<?= urlencode($username) ?>" class="btn btn-warning">E-Transfer</a>
                <a href="../index.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                ❌ Invalid login.
            </div>
            <a href="login.php" class="btn btn-outline-danger">Try Again</a>
        <?php endif; ?>

    </div>
</body>
</html>

<?php
$conn->close();
?>
