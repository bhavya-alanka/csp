<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin-login.html");
    exit();
}

// Get login details
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// Check empty fields
if ($username === "" || $password === "") {
    header("Location: ../admin-login.html");
    exit();
}

// PostgreSQL query
$sql = "SELECT * FROM admin WHERE username = $1";

$result = pg_query_params($conn, $sql, [$username]);

if (!$result) {
    die("Login query failed.");
}

$row = pg_fetch_assoc($result);

// Verify password
if ($row && (
    password_verify($password, $row["password"]) ||
    hash_equals((string)$row["password"], $password)
)) {

    session_regenerate_id(true);

    $_SESSION["admin"] = $row["username"];

    header("Location: ../admin-dashboard.php");
    exit();
}

// Invalid login
header("Location: ../admin-login.html?error=invalid");
exit();

?>