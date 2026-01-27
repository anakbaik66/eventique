<?php
$conn = new mysqli('localhost', 'root', '', 'eventique');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

echo "--- VENDOR COLUMNS ---\n";
$res = $conn->query("SHOW COLUMNS FROM vendor");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
$conn->close();
