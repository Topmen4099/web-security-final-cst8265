<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDBConnection();

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $passwordHash]);

        $userId = $pdo->lastInsertId();
        $stmt = $pdo->prepare("INSERT INTO accounts (user_id) VALUES (?)");
        $stmt->execute([$userId]);

        echo "Registration successful! <a href='login.php'>Login here</a>";
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            echo "Username or email already exists.";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>
