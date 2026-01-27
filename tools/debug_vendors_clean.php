<?php
// Clean debug script
$conn = new mysqli('localhost', 'root', '', 'eventique');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

echo "--- VENDOR COLUMNS ---\n";
$res = $conn->query("SHOW COLUMNS FROM vendor");
while($row = $res->fetch_assoc()) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}

echo "\n--- VENDOR DATA ---\n";
$res = $conn->query("SELECT * FROM vendor");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
$conn->close();
