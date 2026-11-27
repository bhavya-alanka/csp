<?php

require_once __DIR__ . "/php/db.php";

$username = "admin";
$password = "admin123";

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, role)
        VALUES ($1, $2, 'admin')
        ON CONFLICT (username) DO NOTHING";

$result = pg_query_params($conn, $sql, [$username, $hashedPassword]);

if ($result) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . pg_last_error($conn);
}

pg_close($conn);

?>
