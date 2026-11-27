<?php

// Start session before any output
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

// Check if fields are empty
if ($username === "" || $password === "") {
    header("Location: ../admin-login.html");
    exit();
}

// Query admin table
$sql = "SELECT * FROM admin WHERE username = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Login query failed.");
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

// Verify password
if ($row && (
    password_verify($password, $row["password"]) ||
    hash_equals((string)$row["password"], $password)
)) {

    // Regenerate session ID for security
    session_regenerate_id(true);

    // Store admin session
    $_SESSION["admin"] = $row["username"];

    mysqli_stmt_close($stmt);

    header("Location: ../admin-dashboard.php");
    exit();
}

// Invalid credentials
mysqli_stmt_close($stmt);

header("Location: ../admin-login.html?error=invalid");
exit();

?>