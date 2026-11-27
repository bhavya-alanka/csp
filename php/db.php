<?php

mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$database = getenv("DB_NAME") ?: "hospital_db";
$port = getenv("DB_PORT") ?: 3306;

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database,
    (int)$port
);

if (!$conn) {
    die("Database connection failed. Please check database configuration.");
}

mysqli_set_charset($conn, "utf8mb4");

?>