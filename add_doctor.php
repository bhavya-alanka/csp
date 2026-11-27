<?php
session_start();

require_once __DIR__ . "/php/db.php";

// Check admin login
if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

$message = "";

// Fetch departments for dropdown
$departments = pg_query(
    $conn,
    "SELECT department_name FROM departments ORDER BY department_name ASC"
);

if (!$departments) {
    die("Department Query Error: " . pg_last_error($conn));
}

// Add doctor
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $doctor_name = trim($_POST["doctor_name"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $experience = trim($_POST["experience"] ?? "");

    $image = "";

    // Upload doctor image
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {

        $upload_dir = "uploads/doctors/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $allowed_types = ["jpg", "jpeg", "png", "webp"];

        $extension = strtolower(
            pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $allowed_types, true)) {
            $message = "Only JPG, JPEG, PNG and WEBP images are allowed.";
        } else {

            $image_name = uniqid("doctor_", true) . "." . $extension;
            $image_path = $upload_dir . $image_name;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
                $image = $image_path;
            } else {
                $message = "Doctor image upload failed.";
            }
        }
    }

    // Validate and insert
    if ($message === "") {

        if ($doctor_name === "" || $department === "" || $experience === "") {

            $message = "Please fill all required fields.";

        } elseif (!is_numeric($experience) || (float)$experience < 0) {

            $message = "Please enter a valid experience.";

        } else {

            $experienceFormatted = $experience . " Years";

            $sql = "INSERT INTO doctors
                    (doctor_name, department, experience, image)
                    VALUES ($1, $2, $3, $4)";

            $result = pg_query_params(
                $conn,
                $sql,
                [$doctor_name, $department, $experienceFormatted, $image]
            );

            if ($result) {

                header("Location: manage_doctors.php?success=added");
                exit();

            } else {

                $message = "Error adding doctor: " . pg_last_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Doctor | Government Hospital</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    }

.admin-header {
    background: #1565c0;
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-header h1 {
    margin: 0;
}

.admin-nav {
    background: #0d47a1;
}

.admin-nav ul {
    margin: 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    list-style: none;
}

.admin-nav ul li a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 15px 25px;
}

.admin-nav ul li a:hover {
    background: #1976d2;
}

.container {
    width: 95%;
    margin: 40px auto;
}

.form-box {
    max-width: 600px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.form-box h2 {
    color: #0d47a1;
    margin-bottom: 20px;
    text-align: center;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
}

.submit-btn {
    background: #28a745;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 5px;
    font-size: 15px;
    cursor: pointer;
}

.submit-btn:hover {
    background: #218838;
}

.back-btn {
    display: inline-block;
    background: #6c757d;
    color: white;
    padding: 12px 22px;
    border-radius: 5px;
    text-decoration: none;
    margin-left: 10px;
}

.message {
    background: #ffebee;
    color: #c62828;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 18px;
    text-align: center;
}

footer {
    background: #0d47a1;
    color: white;
    text-align: center;
    padding: 18px;
    margin-top: 40px;
}

</style>

</head>

<body>

<!-- Header -->
<div class="admin-header">

    <h1>
        <i class="fa-solid fa-hospital"></i>
        Government Hospital Admin
    </h1>

    <div>Welcome <?php echo htmlspecialchars($_SESSION["admin"]); ?></div>

</div>

<!-- Navigation -->
<div class="admin-nav">

    <ul>
        <li><a href="admin-dashboard.php">Dashboard</a></li>
        <li><a href="manage_doctors.php">Doctors</a></li>
        <li><a href="manage_departments.php">Departments</a></li>
        <li><a href="manage_timings.php">Timings</a></li>
        <li><a href="manage_appointment.php">Appointments</a></li>
        <li><a href="manage_messages.php">Messages</a></li>
        <li><a href="php/logout.php">Logout</a></li>
    </ul>

</div>

<!-- Main Content -->
<div class="container">

    <div class="form-box">

        <h2>
            <i class="fa-solid fa-user-doctor"></i>
            Add New Doctor
        </h2>

        <?php if ($message !== "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Doctor Name</label>

                <input type="text"
                       name="doctor_name"
                       placeholder="Enter doctor name"
                       required>
            </div>

            <div class="form-group">
                <label>Department</label>

                <select name="department" required>
                    <option value="">Select Department</option>

                    <?php while ($dept = pg_fetch_assoc($departments)) { ?>

                        <option value="<?php echo htmlspecialchars($dept['department_name']); ?>">
                            <?php echo htmlspecialchars($dept['department_name']); ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Experience (Years)</label>

                <input type="number"
                       name="experience"
                       min="0"
                       placeholder="Enter experience"
                       required>
            </div>

            <div class="form-group">
                <label>Doctor Image</label>

                <input type="file"
                       name="image"
                       accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-save"></i>
                Add Doctor
            </button>

            <a href="manage_doctors.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

        </form>

    </div>

</div>

<footer>
    © 2026 Government Hospital Information System
</footer>

</body>
</html>

