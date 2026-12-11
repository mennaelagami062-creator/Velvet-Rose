<?php
// ===== Database connection =====
// Change these 4 values to match your hosting (e.g. InfinityFree gives you all of them)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'velvet_rose_cafe';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$dbError = (bool) $conn->connect_error;
if (!$dbError) {
    $conn->set_charset('utf8mb4');
}
