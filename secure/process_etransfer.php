<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request.");
}

$amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
if ($amount === false || $amount <= 0) {
    die("Invalid transfer amount.");
}

$receiverUsername = trim($_POST['receiver']);
if ($receiverUsername === '') {
    die("Receiver username required.");
}

if ($receiverUsername === $_SESSION['username']) {
    die("You can't transfer money to yourself.");
}

$pdo = getDBConnection();
$senderId = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // Get receiver ID
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
    $stmt->execute([':username' => $receiverUsername]);
    $receiver = $stmt->fetch();
    if (!$receiver) {
        throw new Exception("Receiver not found.");
    }
    $receiverId = $receiver['id'];

    // Check sender balance
    $stmt = $pdo->prepare("SELECT balance FROM accounts WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $senderId]);
    $account = $stmt->fetch();
    if (!$account || $account['balance'] < $amount) {
        throw new Exception("Insufficient funds.");
    }

    // Deduct from sender
    $stmt = $pdo->prepare("UPDATE accounts SET balance = balance - :amount WHERE user_id = :user_id");
    $stmt->execute([':amount' => $amount, ':user_id' => $senderId]);

    // Add to receiver
    $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + :amount WHERE user_id = :user_id");
    $stmt->execute([':amount' => $amount, ':user_id' => $receiverId]);

    // Log transaction
    $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, type, amount) VALUES (:sender_id, :receiver_id, 'transfer', :amount)");
    $stmt->execute([':sender_id' => $senderId, ':receiver_id' => $receiverId, ':amount' => $amount]);

		// Log transaction
		$stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, type, amount) VALUES (:sender_id, :receiver_id, 'transfer', :amount)");
		$stmt->execute([':sender_id' => $senderId, ':receiver_id' => $receiverId, ':amount' => $amount]);

    $pdo->commit();

    echo "Transfer successful: $$amount to $receiverUsername. <a href='etransfer.php'>Back</a>";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
