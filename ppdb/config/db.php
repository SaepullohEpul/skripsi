<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'ppdb_db';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Database connection error: ' . mysqli_connect_error());
}

function esc($s) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($s));
}
?>