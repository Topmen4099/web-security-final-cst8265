<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Secure Deposit</title></head>
<body>
<h2>Deposit Money (Secure)</h2>
<form method="POST" action="process_deposit.php">
    Amount: <input type="number" step="0.01" name="amount" required><br>
    <button type="submit">Deposit</button>
</form>
<a href="../index.php">Back to Dashboard</a>
</body>
</html>
