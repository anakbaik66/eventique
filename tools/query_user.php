<?php
$mysqli = new mysqli('localhost', 'root', '', 'eventique');
if ($mysqli->connect_errno) {
    echo "CONNECT_ERROR: " . $mysqli->connect_error . PHP_EOL;
    exit(1);
}
$id = 17;
$sql = "SELECT user_id, nama, email, peran, tanggal_daftar FROM user WHERE user_id = $id";
if ($res = $mysqli->query($sql)) {
    $row = $res->fetch_assoc();
    echo json_encode($row, JSON_PRETTY_PRINT) . PHP_EOL;
    $res->free();
} else {
    echo "QUERY_ERROR: " . $mysqli->error . PHP_EOL;
    exit(2);
}
$mysqli->close();
