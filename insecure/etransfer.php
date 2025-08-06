<?php $username = $_GET['username'] ?? ''; ?>
<!DOCTYPE html>
<html>
<head><title>Insecure E-Transfer</title></head>
<body>
<h2>E-Transfer (Insecure)</h2>
<form method="POST" action="process_etransfer.php">
    <input type="hidden" name="sender" value="<?= htmlspecialchars($username) ?>">
    To (username): <input type="text" name="receiver" required><br>
    Amount: <input type="number" step="0.01" name="amount" required><br>
    <button type="submit">Send</button>
</form>
<a href="login.php">Back to Login</a>
<br>
<a href="../index.php">Back to Dashboard</a>
</body>
</html>
