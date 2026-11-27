<?php

session_start();

require_once __DIR__ . "/php/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

// Get department ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Department ID");
}

$id = (int) $_GET['id'];

$message = "";

// Fetch existing department details
$result = pg_query_params(
    $conn,
    "SELECT * FROM departments WHERE department_id = $1",
    [$id]
);

if (!$result) {
    die("Database query failed.");
}

$department = pg_fetch_assoc($result);

if (!$department) {
    die("Department not found");
}

// Update department details
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $department_name = trim($_POST['department_name'] ?? '');
    $doctor_name = trim($_POST['doctor_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');

    $update = pg_query_params(
        $conn,
        "UPDATE departments
         SET department_name = $1,
             doctor_name = $2,
             description = $3,
             image = $4
         WHERE department_id = $5",
        [$department_name, $doctor_name, $description, $image, $id]
    );

    if ($update) {

        header("Location: manage_departments.php");
        exit();

    } else {
        $message = "Error updating department details: " . pg_last_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Department</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(180deg, rgba(8,32,74,0.38) 0%, rgba(13,71,161,0.28) 50%, rgba(8,32,74,0.40) 100%), url('images/hero-bg.jpg') center center / cover no-repeat fixed; min-height: 100vh;
}

.header {
    background: #1565c0;
    color: white;
    padding: 20px;
    text-align: center;
}

.container {
    width: 90%;
    max-width: 600px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #1565c0;
}

label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 5px;
}

textarea {
    height: 100px;
    resize: vertical;
}

button {
    width: 100%;
    padding: 13px;
    margin-top: 25px;
    background: #1565c0;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #0d47a1;
}

.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #1565c0;
    text-decoration: none;
}

.error {
    color: red;
    text-align: center;
}

</style>
</head>

<body>

<div class="header">
    <h1>Government Hospital Admin</h1>
</div>

<div class="container">

<h2>Edit Department Details</h2>

<?php if ($message !== ""): ?>
<p class="error"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST">

<label>Department Name</label>
<input type="text" name="department_name"
value="<?php echo htmlspecialchars($department['department_name'] ?? ''); ?>"
required>

<label>Doctor Name</label>
<input type="text" name="doctor_name"
value="<?php echo htmlspecialchars($department['doctor_name'] ?? ''); ?>"
required>

<label>Description</label>
<textarea name="description" required><?php
echo htmlspecialchars($department['description'] ?? '');
?></textarea>

<label>Department Image Filename</label>
<input type="text" name="image"
value="<?php echo htmlspecialchars($department['image'] ?? ''); ?>">

<button type="submit">Update Department</button>

</form>

<a class="back" href="manage_departments.php">
Back to Manage Departments
</a>

</div>

</body>
</html>
