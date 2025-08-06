<?php $username = $_GET['username'] ?? ''; ?>
<!DOCTYPE html>
<html>
<head><title>Insecure Deposit</title></head>
<body>
<h2>Deposit Money (Insecure)</h2>
<form method="POST" action="process_deposit.php">
    <input type="hidden" name="username" value="<?= htmlspecialchars($username) ?>">
    Amount: <input type="number" step="0.01" name="amount" required><br>
    <button type="submit">Deposit</button>
</form>
<a href="login.php">Back to Login</a>
</body>
</html>
