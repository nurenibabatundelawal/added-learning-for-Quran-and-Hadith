<?php
// php/db_connect.php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'cal_hadith_quran';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    error_log("DB connection failed: " . $mysqli->connect_error);
    die('Database connection failed');
}

$mysqli->set_charset('utf8mb4');

// FIXED: helper must return the prepared statement
function db_prepare($query) {
    global $mysqli;
    return $mysqli->prepare($query);
}
