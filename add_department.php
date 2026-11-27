
<?php
session_start();

require_once __DIR__ . "/php/db.php";

// Check admin login
if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

$message = "";

// Add department
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $department_name = trim($_POST["department_name"]);
    $doctor_name = trim($_POST["doctor_name"]);
    $description = trim($_POST["description"]);

    $image = "";

    // Upload department image
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $upload_dir = "uploads/departments/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $allowed_types = ["jpg", "jpeg", "png", "webp"];
        $extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_types)) {
            $message = "Only JPG, JPEG, PNG and WEBP images are allowed.";
        } else {

            $image_name = uniqid("department_", true) . "." . $extension;
            $image_path = $upload_dir . $image_name;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
                $image = $image_path;
            } else {
                $message = "Image upload failed.";
            }
        }
    }

    if ($message == "") {

        if ($department_name == "" || $doctor_name == "" || $description == "") {
            $message = "Please fill all required fields.";
        } else {

            $sql = "INSERT INTO departments
                    (department_name, doctor_name, description, image)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {
                $message = "Database Error: " . mysqli_error($conn);
            } else {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssss",
                    $department_name,
                    $doctor_name,
                    $description,
                    $image
                );

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: manage_departments.php?success=added");
                    exit();
                } else {
                    $message = "Error adding department: " . mysqli_stmt_error($stmt);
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

<title>Add Department</title>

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
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 15px;
}

.form-group textarea {
    height: 110px;
    resize: vertical;
}

.form-group input:focus,
.form-group textarea:focus {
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
            <i class="fa-solid fa-plus-circle"></i>
            Add New Department
        </h2>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Department Name</label>
                <input type="text"
                       name="department_name"
                       placeholder="Enter department name"
                       required>
            </div>

            <div class="form-group">
                <label>Doctor Name</label>
                <input type="text"
                       name="doctor_name"
                       placeholder="Enter doctor name"
                       required>
            </div>

            <div class="form-group">
                <label>Department Description</label>
                <textarea name="description"
                          placeholder="Enter department description"
                          required></textarea>
            </div>

            <div class="form-group">
                <label>Department Image</label>
                <input type="file"
                       name="image"
                       accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-save"></i>
                Add Department
            </button>

            <a href="manage_departments.php" class="back-btn">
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
