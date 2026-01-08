<?php
$mysqli = new mysqli('localhost', 'root', '', 'eventique');
if ($mysqli->connect_errno) {
    echo "CONNECT_ERROR: " . $mysqli->connect_error . PHP_EOL;
    exit(1);
}
$sql = "SELECT vendor_id, user_id, nama_usaha, status_verifikasi FROM vendor WHERE nama_usaha LIKE 'AutoTest Vendor %' ORDER BY vendor_id DESC LIMIT 20";
if ($res = $mysqli->query($sql)) {
    $rows = array();
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows, JSON_PRETTY_PRINT) . PHP_EOL;
    $res->free();
} else {
    echo "QUERY_ERROR: " . $mysqli->error . PHP_EOL;
    exit(2);
}
$mysqli->close();
