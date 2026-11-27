
<?php

require_once __DIR__ . "/php/db.php";

// Get doctor ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Doctor ID");
}

$id = (int) $_GET['id'];
$message = "";

// Fetch existing doctor details
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM doctors WHERE doctor_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$doctor = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$doctor) {
    die("Doctor not found");
}

// Update doctor details
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $doctor_name = trim($_POST['doctor_name']);
    $department = trim($_POST['department']);
    $experience = trim($_POST['experience']);
    $image = trim($_POST['image']);
    $status = $_POST['status'] ?? '';

    // Validate status
    if (!in_array($status, ['On Duty', 'Leave'], true)) {

        $message = "Please select a valid doctor status.";

    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE doctors
             SET doctor_name = ?,
                 department = ?,
                 experience = ?,
                 image = ?,
                 status = ?
             WHERE doctor_id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sssssi",
            $doctor_name,
            $department,
            $experience,
            $image,
            $status,
            $id
        );

        if (mysqli_stmt_execute($update)) {

            mysqli_stmt_close($update);

            header("Location: manage_doctors.php");
            exit();

        } else {

            $message = "Error updating doctor details: "
                     . mysqli_stmt_error($update);

            mysqli_stmt_close($update);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Doctor</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef5ff;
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

input, select {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
}

select {
    background: white;
    cursor: pointer;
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

.status-duty {
    color: #198754;
}

.status-leave {
    color: #dc3545;
}

</style>

</head>

<body>

<div class="header">

    <h1>Government Hospital Admin</h1>

</div>

<div class="container">

<h2>Edit Doctor Details</h2>

<?php if ($message != ""): ?>

<p class="error">
    <?php echo htmlspecialchars($message); ?>
</p>

<?php endif; ?>

<form method="POST">

    <label>Doctor Name</label>

    <input
        type="text"
        name="doctor_name"
        value="<?php echo htmlspecialchars($doctor['doctor_name'] ?? ''); ?>"
        required
    >

    <label>Department</label>

    <input
        type="text"
        name="department"
        value="<?php echo htmlspecialchars($doctor['department'] ?? ''); ?>"
        required
    >

    <label>Experience</label>

    <input
        type="text"
        name="experience"
        value="<?php echo htmlspecialchars($doctor['experience'] ?? ''); ?>"
        required
    >

    <label>Doctor Image Filename</label>

    <input
        type="text"
        name="image"
        value="<?php echo htmlspecialchars($doctor['image'] ?? ''); ?>"
    >

    <!-- DOCTOR STATUS -->

    <label for="status">Doctor Status</label>

    <select name="status" id="status" required>

        <option value="On Duty"
            <?php echo (($doctor['status'] ?? 'On Duty') == 'On Duty')
                ? 'selected' : ''; ?>>
            On Duty
        </option>

        <option value="Leave"
            <?php echo (($doctor['status'] ?? 'On Duty') == 'Leave')
                ? 'selected' : ''; ?>>
            Leave
        </option>

    </select>

    <button type="submit">
        Update Doctor
    </button>

</form>

<a class="back" href="manage_doctors.php">
    Back to Manage Doctors
</a>

</div>

</body>
</html>
