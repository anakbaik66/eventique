<?php
// Temporary script to update developer password
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'eventique';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = 'admin@gmail.com';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists
$check = $conn->query("SELECT * FROM user WHERE email = '$email'");

if ($check->num_rows == 0) {
    // Insert new user
    $sql = "INSERT INTO user (nama, email, password_hash, peran) VALUES ('Admin', '$email', '$hash', 'admin')";
} else {
    // Update existing user
    $sql = "UPDATE user SET password_hash = '$hash' WHERE email = '$email'";
}

if ($conn->query($sql) === TRUE) {
    echo "SUCCESS! Password updated.\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "Hash: $hash\n";
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
