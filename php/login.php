
<?php

session_start();

require_once __DIR__ . "/db.php";

// Check POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin-login.html");
    exit();
}

// Get login details
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// Check the existing admin table
$sql = "SELECT * FROM admin WHERE username = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $username);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

// Verify password (supports existing plain-text and hashed passwords)
if ($row && (
    password_verify($password, $row["password"]) ||
    hash_equals((string)$row["password"], $password)
)) {

    // Start secure session
    session_regenerate_id(true);

    $_SESSION["admin"] = $row["username"];

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Redirect to dashboard
    header("Location: ../admin-dashboard.php");
    exit();

}

// Invalid login
mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "<script>
    alert('Invalid Username or Password');
    window.location.href = '../admin-login.html';
</script>";

?>
