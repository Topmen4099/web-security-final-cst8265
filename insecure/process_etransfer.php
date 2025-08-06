<?php
// Password:
$conn = new mysqli("127.0.0.1", "root", "CST8250!", "insecure_banking_db");

$sender = $_POST['sender'];
$receiver = $_POST['receiver'];
$amount = floatval($_POST['amount']);

if ($amount <= 0) {
    die("Invalid transfer amount.");
}

// Get sender id and balance
$senderRes = $conn->query("SELECT id FROM users WHERE username = '$sender'");
$receiverRes = $conn->query("SELECT id FROM users WHERE username = '$receiver'");
if (!$senderRes || !$receiverRes || $senderRes->num_rows === 0 || $receiverRes->num_rows === 0) {
    die("Sender or receiver not found.");
}
$senderId = $senderRes->fetch_assoc()['id'];
$receiverId = $receiverRes->fetch_assoc()['id'];

// Check sender balance
$balRes = $conn->query("SELECT balance FROM accounts WHERE user_id = $senderId");
$balance = $balRes->fetch_assoc()['balance'];
if ($balance < $amount) {
    die("Insufficient funds.");
}

// Deduct from sender
$conn->query("UPDATE accounts SET balance = balance - $amount WHERE user_id = $senderId");

// Add to receiver
$conn->query("UPDATE accounts SET balance = balance + $amount WHERE user_id = $receiverId");

// Log transaction
$conn->query("INSERT INTO transactions (sender_username, receiver_username, type, amount) VALUES ('$sender', '$receiver', 'transfer', $amount)");

echo "Transferred $$amount from $sender to $receiver.<br><a href='etransfer.php?username=$sender'>Back</a>";
?>
