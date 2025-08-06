<?php
require_once 'db_connect.php';
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Login Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="text-center mb-4 text-primary">Secure Login Result</h1>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDBConnection();

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="alert alert-danger">❌ Invalid email format.</div>';
        echo '<a href="login.php" class="btn btn-outline-danger">Try Again</a>';
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $username = htmlspecialchars($user['username']);
        echo "<div class='alert alert-success'>✅ Login successful! Welcome, <strong>$username</strong>.</div>";
        ?>
        <div class="d-flex gap-2">
            <a href="deposit.php" class="btn btn-primary">Deposit</a>
            <a href="etransfer.php" class="btn btn-warning">E-Transfer</a>
            <a href="../index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        <?php
    } else {
        echo '<div class="alert alert-danger">❌ Invalid email or password.</div>';
        echo '<a href="login.php" class="btn btn-outline-danger">Try Again</a>';
    }
}
?>

</div>
</body>
</html>
