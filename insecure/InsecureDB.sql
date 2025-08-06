-- Insecure Banking Application Database
CREATE DATABASE IF NOT EXISTS insecure_banking_db;
USE insecure_banking_db;

-- 2. Insecure users table (storing passwords in plain text)
-- In the users table, we store the passwords in plain text format instead of using a hash which is possibly the most dangerous thing you can do.
CREATE TABLE users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	username VARCHAR(50),
	email VARCHAR(100),
	password VARCHAR(255),
	created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- As for the accounts table, the user_id does not reference an actual user and can be any integer.
-- The balance variable is a float type which might cause some rounding errors and does not follow best practices.
CREATE TABLE accounts (
	id INT AUTO_INCREMENT PRIMARY KEY,
	user_id INT,
	balance FLOAT DEFAULT 0
);

-- Instead of storing the transactions from one user ID to another, we use the username which can be the same for two users and is not secure.
-- The transaction type is not limited and can be any varchar from 0 to 10 letters.
-- And just like the tables above, we have no foreign keys for the users.
CREATE TABLE transactions (
	id INT AUTO_INCREMENT PRIMARY KEY,
	sender_username VARCHAR(50),
	receiver_username VARCHAR(50),
	type VARCHAR(10),
	amount FLOAT,
	created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
