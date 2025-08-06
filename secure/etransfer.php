<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Secure E-Transfer</title></head>
<body>
<h2>E-Transfer (Secure)</h2>
<form method="POST" action="process_etransfer.php">
    To (username): <input type="text" name="receiver" required><br>
    Amount: <input type="number" step="0.01" name="amount" required><br>
    <button type="submit">Send</button>
</form>
<a href="../index.php">Back to Dashboard</a>
</body>
</html>
