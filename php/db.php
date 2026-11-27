<?php

// Connect to Render PostgreSQL database

$database_url = getenv("DATABASE_URL");

if (!$database_url) {
    die("Database configuration is missing.");
}

$conn = pg_connect($database_url);

if (!$conn) {
    die("Database Connection Failed.");
}

?>