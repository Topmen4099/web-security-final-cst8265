<?php
	$config = parse_ini_file('/db.ini', true);

	if (!$config || !isset($config['database'])) {
		die("Error: Could not load database configuration.");
	}

	$dbConfig = $config['database'];

	$host = $dbConfig['host'];
	$db   = $dbConfig['dbname'];
	$user = $dbConfig['user'];
	$pass = $dbConfig['password'];
	$charset = 'utf8mb4';

	$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
	
	$options = [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => false,
	];

	try {
		$pdo = new PDO($dsn, $user, $pass, $options);
	} catch (PDOException $e) {
		die("Database connection failed: " . $e->getMessage());
	}
?>
