<?php
$conn = new mysqli('localhost', 'root', '', 'eventique');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$res = $conn->query("SELECT vendor_id, nama_usaha, status_verifikasi, HEX(status_verifikasi) as hex_status FROM vendor");
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['vendor_id'] . " | Name: " . $row['nama_usaha'] . " | Status: [" . $row['status_verifikasi'] . "] | Hex: " . $row['hex_status'] . "\n";
}
$conn->close();
