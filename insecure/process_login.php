<?php
$conn = new mysqli("localhost", "root", "root", "insecure_banking_db");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<p>✅ Insecure login successful! Welcome, $username</p>";
    echo "<a href='deposit.php?username=$username'>Deposit</a> | ";
    echo "<a href='etransfer.php?username=$username'>E-Transfer</a>";
} else {
    echo "<p>❌ Invalid login. <a href='login.php'>Try again</a></p>";
}
?>
