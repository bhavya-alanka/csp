<?php

session_start();

require_once __DIR__ . "/php/db.php";

// Check admin login
if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

// Get timing ID
$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    die("Invalid Timing ID");
}

// Fetch existing timing
$result = pg_query_params(
    $conn,
    "SELECT * FROM timings WHERE timing_id = $1",
    [$id]
);

if (!$result) {
    die("Database query failed.");
}

$row = pg_fetch_assoc($result);

if (!$row) {
    die("Timing record not found");
}

// Update timing
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $department = trim($_POST["department"] ?? "");
    $doctor = trim($_POST["doctor"] ?? "");
    $days = trim($_POST["days"] ?? "");
    $timing = trim($_POST["timing"] ?? "");

    if (
        $department === "" ||
        $doctor === "" ||
        $days === "" ||
        $timing === ""
    ) {
        $error = "Please fill all fields.";
    } else {

        $update = pg_query_params(
            $conn,
            "UPDATE timings
             SET department = $1, doctor = $2, days = $3, timing = $4
             WHERE timing_id = $5",
            [$department, $doctor, $days, $timing, $id]
        );

        if ($update) {

            pg_close($conn);

            header("Location: manage_timings.php");
            exit();

        } else {
            $error = "Update failed: " . pg_last_error($conn);
        }
    }

    // Preserve submitted values if validation or update fails
    $row["department"] = $department;
    $row["doctor"] = $doctor;
    $row["days"] = $days;
    $row["timing"] = $timing;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit OP Timing | Government Hospital</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(180deg, rgba(8,32,74,0.38) 0%, rgba(13,71,161,0.28) 50%, rgba(8,32,74,0.40) 100%), url('images/hero-bg.jpg') center center / cover no-repeat fixed; min-height: 100vh;
}

.header {
    background: #1565c0;
    color: white;
    padding: 22px;
    text-align: center;
}

.container {
    max-width: 650px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

h2 {
    color: #1565c0;
    text-align: center;
    margin-bottom: 25px;
}

label {
    display: block;
    font-weight: bold;
    margin: 15px 0 7px;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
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
    color: #dc3545;
    text-align: center;
}

</style>

</head>

<body>

<div class="header">
    <h1>Government Hospital Admin</h1>
</div>

<div class="container">

    <h2>Edit OP Timings</h2>

    <?php if (!empty($error)) { ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Department</label>

        <input type="text"
               name="department"
               value="<?php echo htmlspecialchars($row['department']); ?>"
               required>

        <label>Doctor Name</label>

        <input type="text"
               name="doctor"
               value="<?php echo htmlspecialchars($row['doctor']); ?>"
               required>

        <label>Working Days</label>

        <input type="text"
               name="days"
               value="<?php echo htmlspecialchars($row['days']); ?>"
               required>

        <label>OP Timing</label>

        <input type="text"
               name="timing"
               value="<?php echo htmlspecialchars($row['timing']); ?>"
               placeholder="09:00 AM - 05:00 PM"
               required>

        <button type="submit">
            Update Timing
        </button>

    </form>

    <a href="manage_timings.php" class="back">
        ← Back to Manage Timings
    </a>

</div>

</body>
</html>

<?php
pg_close($conn);
?>
