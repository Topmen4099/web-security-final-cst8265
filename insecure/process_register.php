<?php
// Password:
$conn = new mysqli("127.0.0.1", "root", "CST8250!", "insecure_banking_db");

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password']; // STORED IN PLAINTEXT 😱

// Insert into users
$sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
if ($conn->query($sql)) {
    $userId = $conn->insert_id;

    // Create default account with $0 balance
    $conn->query("INSERT INTO accounts (user_id, balance) VALUES ($userId, 0)");

    echo "<p>✅ Insecure registration successful!</p><a href='login.php'>Go to Login</a>";
} else {
    echo "<p>❌ Registration failed: " . $conn->error . "</p>";
}
?>
