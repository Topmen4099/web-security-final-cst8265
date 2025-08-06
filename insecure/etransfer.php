<?php $username = $_GET['username'] ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insecure E-Transfer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4 text-danger">Insecure E-Transfer</h1>
        <form method="POST" action="process_etransfer.php">
            <input type="hidden" name="sender" value="<?= htmlspecialchars($username) ?>">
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
            <button type="submit" class="btn btn-danger">Send</button>
        </form>
        <a href="../index.php" class="btn btn-link mt-3">Back to Dashboard</a>
    </div>
</body>
</html>
