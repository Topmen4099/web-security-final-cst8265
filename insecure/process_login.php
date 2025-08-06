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

// Output the query so you can see the injection working
echo "<p><strong>Executed SQL:</strong> <code>$sql</code></p>";

if ($result && $result->num_rows > 0) {
    echo "<p class='text-success'>✅ Insecure login successful! Welcome, <strong>$username</strong></p>";
    echo "<a href='deposit.php?username=$username'>Deposit</a> | ";
    echo "<a href='etransfer.php?username=$username'>E-Transfer</a>";
} else {
    echo "<p class='text-danger'>❌ Invalid login.</p>";
    echo "<p><a href='login.php'>Try again</a></p>";
}

$conn->close();
?>
