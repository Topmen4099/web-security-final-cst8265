-- Secure Banking Application Database
CREATE DATABASE IF NOT EXISTS secure_banking_db;
USE secure_banking_db;

-- In the Users table, we hash the user password to ensure security
CREATE TABLE users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	username VARCHAR(50) NOT NULL UNIQUE,
	email VARCHAR(100) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- By using the decimal type for the account balance, we make sure there are no rounding errors.
-- We also reference the user by a foreign key and use a cascade so that deleting the user, results in their accounts being removed as well.
CREATE TABLE accounts (
	id INT AUTO_INCREMENT PRIMARY KEY,
	user_id INT NOT NULL,
	balance DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
	FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- The transactions tabls has an enum to see if the transaction type is either a transfer or a deposit.
-- Also, regardless of the transaction type, there will always be a receiver so the receiver_id cannot be null.
-- And of course, we used foreign keys for the sender and receiver ID's.
CREATE TABLE transactions (
	id INT AUTO_INCREMENT PRIMARY KEY,
	sender_id INT,
	receiver_id INT NOT NULL,
	type ENUM('deposit', 'transfer') NOT NULL,
	amount DECIMAL(12,2) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE SET NULL,
	FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- By creating audit logs, we can keep track of the user actions and track malicious actions.
CREATE TABLE audit_logs (
	id INT AUTO_INCREMENT PRIMARY KEY,
	user_id INT,
	action VARCHAR(100) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
