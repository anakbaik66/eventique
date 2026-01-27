<?php
$conn = new mysqli('localhost', 'root', '', 'eventique');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$res = $conn->query("SELECT * FROM vendor LIMIT 1");
$row = $res->fetch_assoc();
file_put_contents('vendor_dump.txt', print_r($row, true));
$conn->close();
