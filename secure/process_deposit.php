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
    die("Invalid deposit amount.");
}

$pdo = getDBConnection();
$user_id = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // Update account balance
    $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + :amount WHERE user_id = :user_id");
    $stmt->execute([':amount' => $amount, ':user_id' => $user_id]);

    // Insert transaction: sender_id NULL for deposit
    $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, type, amount) VALUES (NULL, :user_id, 'deposit', :amount)");
    $stmt->execute([':user_id' => $user_id, ':amount' => $amount]);

    $pdo->commit();

    echo "Deposit successful: $$amount. <a href='deposit.php'>Back</a>";
} catch (Exception $e) {
    $pdo->rollBack();
    die("Error: " . $e->getMessage());
}
?>
