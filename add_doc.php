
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
$departments = mysqli_query(
    $conn,
    "SELECT department_name FROM departments ORDER BY department_name ASC"
);

if (!$departments) {
    die("Department Query Error: " . mysqli_error($conn));
}

// Add doctor
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $doctor_name = trim($_POST["doctor_name"]);
    $department = trim($_POST["department"]);
    $experience = trim($_POST["experience"]);

    $image = "";

    // Upload doctor image
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $upload_dir = "uploads/doctors/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $allowed_types = ["jpg", "jpeg", "png", "webp"];

        $extension = strtolower(
            pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $allowed_types)) {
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
    if ($message == "") {

        if ($doctor_name == "" || $department == "" || $experience == "") {

            $message = "Please fill all required fields.";

        } elseif (!is_numeric($experience) || $experience < 0) {

            $message = "Please enter a valid experience.";

        } else {

            $sql = "INSERT INTO doctors
                    (doctor_name, department, experience, image)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {

                $message = "Database Error: " . mysqli_error($conn);

            } else {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssss",
                    $doctor_name,
                    $department,
                    $experience,
                    $image
                );

                if (mysqli_stmt_execute($stmt)) {

                    header("Location: manage_doctors.php?success=added");
                    exit();

                } else {

                    $message = "Error adding doctor: " . mysqli_stmt_error($stmt);
                }

                mysqli_stmt_close($stmt);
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

<title>Add Doctor</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef5ff;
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
    list-style: none;
    display: flex;
    flex-wrap: wrap;
    margin: 0;
    padding: 0;
}

.admin-nav ul li a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 15px 20px;
}

.admin-nav ul li a:hover {
    background: #1976d2;
}

.container {
    width: 90%;
    max-width: 750px;
    margin: 35px auto;
}

.form-box {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 8px 20px rgba(0,0,0,.1);
}

.form-box h2 {
    color: #1565c0;
    margin-top: 0;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 15px;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #1565c0;
}

.submit-btn {
    background: #28a745;
    color: white;
    padding: 12px 22px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.submit-btn:hover {
    background: #218838;
}

.back-btn {
    display: inline-block;
    background: #6c757d;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 5px;
    margin-left: 8px;
}

.message {
    background: #f8d7da;
    color: #842029;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
}

footer {
    margin-top: 40px;
    background: #1565c0;
    color: white;
    text-align: center;
    padding: 15px;
}

@media(max-width:600px) {
    .admin-header {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }

    .form-box {
        padding: 20px;
    }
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

    <div>Welcome Admin</div>

</div>

<!-- Navigation -->
<div class="admin-nav">

    <ul>
        <li><a href="admin-dashboard.php">Dashboard</a></li>
        <li><a href="manage_doctors.php">Doctors</a></li>
        <li><a href="manage_departments.php">Departments</a></li>
        <li><a href="manage_timings.php">Timings</a></li>
        <li><a href="manage_appointments.php">Appointments</a></li>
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

        <?php if ($message != "") { ?>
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

                    <?php while ($dept = mysqli_fetch_assoc($departments)) { ?>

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
