<?php
require_once 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDBConnection();

    $email = trim($_POST['email']);
    $password = $_POST['password'];
		
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit;
    }
		
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        echo "Login successful! Welcome, " . htmlspecialchars($user['username']) . ".";
        // redirect to dashboard or home
        echo "<br>";
        echo "<a href='../index.php'>Back to Dashboard</a>";
    } else {
        echo "Invalid email or password.";
    }
}
?>
