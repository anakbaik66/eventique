<?php
// Debug script to check vendor data
$conn = new mysqli('localhost', 'root', '', 'eventique');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== VENDOR TABLE STRUCTURE ===\n";
$result = $conn->query("DESCRIBE vendor");
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . " | " . $row['Type'] . " | " . $row['Default'] . "\n";
}

echo "\n=== ALL VENDORS ===\n";
$result = $conn->query("SELECT vendor_id, nama_usaha, status_verifikasi, user_id FROM vendor");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['vendor_id'] . " | Name: " . $row['nama_usaha'] . " | Status: '" . $row['status_verifikasi'] . "' | User ID: " . $row['user_id'] . "\n";
    }
} else {
    echo "No vendors found in database!\n";
}

echo "\n=== STATUS COUNTS ===\n";
$result = $conn->query("SELECT status_verifikasi, COUNT(*) as count FROM vendor GROUP BY status_verifikasi");
while($row = $result->fetch_assoc()) {
    echo "'" . $row['status_verifikasi'] . "': " . $row['count'] . "\n";
}

$conn->close();
