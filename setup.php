<?php

include "database.php";

// CREATE USERS TABLE

$userTable = "CREATE TABLE IF NOT EXISTS users (
id INT AUTO_INCREMENT PRIMARY KEY,
full_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
phone VARCHAR(20) NOT NULL,
password VARCHAR(255) NOT NULL,
role ENUM('admin', 'help_seeker', 'responder', 'legal_advisor') NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($userTable) !== TRUE) {

    die("Error creating users table: " . $conn->error);

}

// CREATE REQUESTS TABLE

$requestTable = "CREATE TABLE IF NOT EXISTS requests (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
request_type ENUM('emergency', 'legal') NOT NULL,
details TEXT NOT NULL,
status VARCHAR(50) DEFAULT 'Pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($requestTable) !== TRUE) {

    die("Error creating requests table: " . $conn->error);

}


// CREATE RESPONDER UPDATES TABLE

$updateTable = "CREATE TABLE IF NOT EXISTS responder_updates (
id INT AUTO_INCREMENT PRIMARY KEY,
request_id INT NOT NULL,
responder_id INT NOT NULL,
status VARCHAR(50) NOT NULL,
message TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (request_id) REFERENCES requests(id),
FOREIGN KEY (responder_id) REFERENCES users(id)
)";

if ($conn->query($updateTable) !== TRUE) {

    die("Error creating responder_updates table: " . $conn->error);

}


// CREATE INITIAL ADMIN ACCOUNT

$full_name = "SafeHer Admin";
$email = "admin@gmail.com";
$phone = "01712345678";
$password = password_hash("admin123!", PASSWORD_DEFAULT);
$role = "admin";

$stmt = $conn->prepare("INSERT IGNORE INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");

$stmt->bind_param("sssss", $full_name, $email, $phone, $password, $role);

$stmt->execute();

echo "SafeHer database tables and Admin account created successfully!";

echo "<br>Admin Email: admin@gmail.com";

echo "<br>Admin Password: admin123!";


?>
