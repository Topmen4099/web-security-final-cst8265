<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure E-Transfer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4 text-success">Secure E-Transfer</h1>
        <form method="POST" action="process_etransfer.php">
            <div class="mb-3">
                <label for="receiver" class="form-label">To (username)</label>
                <input
                    type="text"
                    class="form-control"
                    id="receiver"
                    name="receiver"
                    placeholder="Enter recipient's username"
                    required
                >
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input
                    type="number"
                    step="0.01"
                    class="form-control"
                    id="amount"
                    name="amount"
                    placeholder="Enter amount to send"
                    required
                >
            </div>
            <button type="submit" class="btn btn-success">Send</button>
        </form>
        <a href="../index.php" class="btn btn-link mt-3">Back to Dashboard</a>
    </div>
</body>
</html>
