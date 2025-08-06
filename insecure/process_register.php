<?php
$conn = new mysqli("localhost", "root", "", "bank");

$username = $_POST['username'];
$password = $_POST['password']; // No hashing!

$sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
if ($conn->query($sql)) {
    echo "<p>✅ Insecure registration successful!</p><a href='login.php'>Go to Login</a>";
} else {
    echo "<p>❌ Error: " . $conn->error . "</p>";
}
?>
