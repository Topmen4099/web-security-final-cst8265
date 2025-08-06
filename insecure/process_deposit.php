<?php
// Password:
$conn = new mysqli("127.0.0.1", "root", "CST8250!", "insecure_banking_db");

$username = $_POST['username'];
$amount = floatval($_POST['amount']);

if ($amount <= 0) {
    die("Invalid deposit amount.");
}

// Get user id
$res = $conn->query("SELECT id FROM users WHERE username = '$username'");
if (!$res || $res->num_rows === 0) {
    die("User not found.");
}

$user = $res->fetch_assoc();
$userId = $user['id'];

// Update account balance
$conn->query("UPDATE accounts SET balance = balance + $amount WHERE user_id = $userId");

// Log transaction (sender_id NULL for deposit, receiver = username)
$conn->query("INSERT INTO transactions (sender_username, receiver_username, type, amount) VALUES (NULL, '$username', 'deposit', $amount)");

echo "Deposited $$amount to $username's account.<br><a href='deposit.php?username=$username'>Back</a>";
?>
