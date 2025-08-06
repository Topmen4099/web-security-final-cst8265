<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    showError("Not logged in.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showError("Invalid request method.");
}

$amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
if ($amount === false || $amount <= 0) {
    showError("Invalid transfer amount.");
}

$receiverUsername = trim($_POST['receiver']);
if ($receiverUsername === '') {
    showError("Receiver username required.");
}

if ($receiverUsername === $_SESSION['username']) {
    showError("You can't transfer money to yourself.");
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
    $stmt = $pdo->prepare("
        INSERT INTO transactions (sender_id, receiver_id, type, amount) 
        VALUES (:sender_id, :receiver_id, 'transfer', :amount)
    ");
    $stmt->execute([
        ':sender_id' => $senderId,
        ':receiver_id' => $receiverId,
        ':amount' => $amount
    ]);

    // Optional: audit log
    $stmt = $pdo->prepare("
        INSERT INTO audit_logs (user_id, action) 
        VALUES (:user_id, :action)
    ");
    $stmt->execute([
        ':user_id' => $senderId,
        ':action' => "Transferred $$amount to $receiverUsername"
    ]);

    $pdo->commit();
    showSuccess("Transfer successful: <strong>$$amount</strong> to <strong>$receiverUsername</strong>.");
} catch (Exception $e) {
    $pdo->rollBack();
    showError("Error: " . htmlspecialchars($e->getMessage()));
}

// --- HTML response functions ---
function showSuccess($message) {
    renderResponse($message, 'success');
}

function showError($message) {
    renderResponse($message, 'danger');
    exit;
}

function renderResponse($message, $alertType) {
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transfer Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="alert alert-$alertType text-center" role="alert">
            $message
        </div>
        <div class="text-center">
            <a href="etransfer.php" class="btn btn-outline-primary mt-3">Back to E-Transfer</a>
            <a href="../index.php" class="btn btn-link mt-3">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
HTML;
}
?>
