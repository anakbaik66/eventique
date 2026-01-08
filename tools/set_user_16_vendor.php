<?php
$mysqli = new mysqli('localhost', 'root', '', 'eventique');
if ($mysqli->connect_errno) {
    echo "CONNECT_ERROR: " . $mysqli->connect_error . PHP_EOL;
    exit(1);
}
$id = 16;
$before = $mysqli->query("SELECT user_id, nama, email, peran FROM user WHERE user_id = $id")->fetch_assoc();
echo "BEFORE:\n" . json_encode($before, JSON_PRETTY_PRINT) . "\n";
if ($mysqli->query("UPDATE user SET peran = 'vendor' WHERE user_id = $id")) {
    echo "UPDATE_OK\n";
} else {
    echo "UPDATE_ERROR: " . $mysqli->error . "\n";
    exit(2);
}
$after = $mysqli->query("SELECT user_id, nama, email, peran FROM user WHERE user_id = $id")->fetch_assoc();
echo "AFTER:\n" . json_encode($after, JSON_PRETTY_PRINT) . "\n";
$mysqli->close();
