<?php
session_start();
require 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deposit Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4 text-success">Deposit Result</h2>

<?php
if (!isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-danger">❌ Not logged in.</div>';
    echo '<a href="login.php" class="btn btn-outline-danger">Login</a>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<div class="alert alert-danger">❌ Invalid request method.</div>';
    echo '<a href="deposit.php" class="btn btn-outline-secondary">Back</a>';
    exit;
}

$amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
if ($amount === false || $amount <= 0) {
    echo '<div class="alert alert-warning">⚠️ Invalid deposit amount.</div>';
    echo '<a href="deposit.php" class="btn btn-warning">Try Again</a>';
    exit;
}

$pdo = getDBConnection();
$user_id = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // Lock row to prevent race conditions
    $stmt = $pdo->prepare("SELECT balance FROM accounts WHERE user_id = :user_id FOR UPDATE");
    $stmt->execute([':user_id' => $user_id]);

    // Update account balance
    $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + :amount WHERE user_id = :user_id");
    $stmt->execute([':amount' => $amount, ':user_id' => $user_id]);

    // Insert transaction: sender_id NULL for deposit
    $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, type, amount) VALUES (NULL, :user_id, 'deposit', :amount)");
    $stmt->execute([':user_id' => $user_id, ':amount' => $amount]);

    // Insert audit log
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action) VALUES (:user_id, :action)");
    $stmt->execute([
        ':user_id' => $user_id,
        ':action' => "Deposited \${$amount}"
    ]);

    $pdo->commit();

    echo "<div class='alert alert-success'>✅ Deposit successful: <strong>\${$amount}</strong>.</div>";
    echo "<a href='deposit.php' class='btn btn-success'>Back</a>";
} catch (Exception $e) {
    $pdo->rollBack();
    echo '<div class="alert alert-danger">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    echo "<a href='deposit.php' class='btn btn-outline-danger'>Try Again</a>";
}
?>

</div>
</body>
</html>
