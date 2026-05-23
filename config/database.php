<?php
// config/database.php — MySQL connection (mysqli)

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';            // set your MySQL password if any (XAMPP default is empty)
$DB_NAME = 'medicare_plus';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
