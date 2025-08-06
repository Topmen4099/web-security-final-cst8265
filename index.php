<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Cool Banking Application</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
	<div class="container mt-5">
		<h1 class="text-center mb-4">Cool Banking Application</h1>

		<div class="row">
			<div class="col-md-6">
				<div class="card border-danger mb-3">
					<div class="card-header bg-danger text-white">Insecure Version</div>
					<div class="card-body">
						<p>This version contains common security flaws for demonstration purposes.</p>
						<a href="/insecure/login.php" class="btn btn-danger mb-2">Login</a>
						<a href="/insecure/register.php" class="btn btn-outline-danger mb-2">Register</a>
						<br>
						<a href="/insecure/deposit.php" class="btn btn-danger mb-2">Deposit Money</a>
						<a href="/insecure/etransfer.php" class="btn btn-outline-danger mb-2">E-Transfer</a>
					</div>
				</div>
			</div>

			<div class="col-md-6">
				<div class="card border-success mb-3">
					<div class="card-header bg-success text-white">Secure Version</div>
					<div class="card-body">
						<p>This version follows security best practices.</p>
						<a href="/secure/login.php" class="btn btn-success mb-2">Login</a>
						<a href="/secure/register.php" class="btn btn-outline-success mb-2">Register</a>
						<br>
						<a href="/secure/deposit.php" class="btn btn-success mb-2">Deposit Money</a>
						<a href="/secure/etransfer.php" class="btn btn-outline-success mb-2">E-Transfer</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
