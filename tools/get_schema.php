<?php
$conn = new mysqli('localhost', 'root', '', 'eventique');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

echo "--- SCHEMA ---\n";
$res = $conn->query("SHOW CREATE TABLE vendor");
$row = $res->fetch_row();
echo $row[1] . "\n\n";

echo "--- STATUS COUNTS ---\n";
$res = $conn->query("SELECT status_verifikasi, COUNT(*) as cnt FROM vendor GROUP BY status_verifikasi");
while($row = $res->fetch_assoc()) {
    echo "'" . $row['status_verifikasi'] . "': " . $row['cnt'] . "\n";
}
$conn->close();
