<?php
session_start();

require_once __DIR__ . "/php/db.php";

// Check admin login
if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

$admin = htmlspecialchars(
    (string) $_SESSION["admin"],
    ENT_QUOTES,
    "UTF-8"
);

$dbError = "";

// Count records from permitted tables
function getCount($conn, $table, &$dbError)
{
    $allowedTables = [
        "doctors",
        "departments",
        "appointments",
        "contact_messages"
    ];

    if (!in_array($table, $allowedTables, true)) {
        $dbError = "Invalid table name.";
        return 0;
    }

    $sql = "SELECT COUNT(*) AS total FROM " . $table;
    $result = pg_query($conn, $sql);

    if ($result === false) {
        $dbError = "Unable to count records in "
                 . $table . ": " . pg_last_error($conn);
        error_log($dbError);
        return 0;
    }

    $row = pg_fetch_assoc($result);
    pg_free_result($result);

    return (int) ($row["total"] ?? 0);
}

// Dashboard statistics
$totalDoctors = getCount($conn, "doctors", $dbError);
$totalDepartments = getCount($conn, "departments", $dbError);
$totalAppointments = getCount($conn, "appointments", $dbError);
$totalMessages = getCount($conn, "contact_messages", $dbError);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Government Hospital</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    color: #333;
}

.admin-header {
    background: #0d47a1;
    color: white;
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.admin-header h1 {
    font-size: 25px;
}

.admin-header p {
    margin-top: 5px;
    font-size: 14px;
}

.logout-btn {
    background: #e53935;
    color: white;
    padding: 11px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}

.logout-btn:hover {
    background: #c62828;
}

.dashboard-container {
    width: 90%;
    max-width: 1300px;
    margin: 35px auto;
}

.welcome {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
}

.welcome h2 {
    color: #0d47a1;
    margin-bottom: 10px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 35px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 18px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    border-left: 5px solid #1565c0;
    transition: 0.3s;
    height: 100%;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 18px rgba(0,0,0,0.12);
}

.stat-icon {
    width: 60px;
    height: 60px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #e3f2fd;
    color: #1565c0;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 25px;
}

.stat-info h3 {
    font-size: 27px;
    color: #0d47a1;
}

.stat-info p {
    font-size: 14px;
    color: #666;
    margin-top: 5px;
}

.section-heading {
    color: #0d47a1;
    margin-bottom: 20px;
    font-size: 23px;
}

.management-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.management-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    transition: 0.3s;
    height: 100%;
}

.management-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 18px rgba(0,0,0,0.12);
}

.management-card i {
    font-size: 35px;
    color: #1565c0;
    margin-bottom: 15px;
}

.management-card h3 {
    margin-bottom: 10px;
    color: #333;
}

.management-card p {
    color: #777;
    font-size: 14px;
    margin-bottom: 18px;
}

.manage-btn {
    display: inline-block;
    background: #1565c0;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
}

.manage-btn:hover {
    background: #0d47a1;
}

.admin-footer {
    background: #0d47a1;
    color: white;
    text-align: center;
    padding: 12px;
    margin-top: 30px;
}

@media (max-width: 900px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .management-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 550px) {
    .stats-grid,
    .management-grid {
        grid-template-columns: 1fr;
    }

    .admin-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .dashboard-container {
        width: 94%;
    }
}
</style>
</head>

<body>

<header class="admin-header">
    <div>
        <h1><i class="fas fa-hospital"></i> Government Hospital</h1>
        <p>Administrator Control Panel</p>
    </div>

    <a href="php/logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</header>

<main class="dashboard-container">

    <section class="welcome">
        <h2>Welcome, <?php echo $admin; ?>!</h2>
        <p>
            Manage hospital information, doctors, departments,
            appointments and patient messages from one place.
        </p>
    </section>

    <?php if ($dbError !== ""): ?>
        <div style="background:#ffebee;color:#b71c1c;
                    padding:15px;margin-bottom:20px;border-radius:6px;">
            <strong>Database Error:</strong>
            <?php echo htmlspecialchars($dbError, ENT_QUOTES, "UTF-8"); ?>
        </div>
    <?php endif; ?>

    <h2 class="section-heading">Dashboard Overview</h2>

    <section class="stats-grid">

        <a href="manage_doctors.php" class="card-link">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-user-md"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalDoctors; ?></h3>
                <p>Total Doctors</p>
            </div>
        </div>
        </a>

        <a href="manage_departments.php" class="card-link">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-hospital-user"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalDepartments; ?></h3>
                <p>Total Departments</p>
            </div>
        </div>
        </a>

        <a href="manage_appointment.php" class="card-link">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalAppointments; ?></h3>
                <p>Total Appointments</p>
            </div>
        </div>
        </a>

        <a href="manage_messages.php" class="card-link">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-envelope"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalMessages; ?></h3>
                <p>Total Messages</p>
            </div>
        </div>
        </a>

    </section>

    <h2 class="section-heading">Hospital Management</h2>

    <section class="management-grid">

        <a href="manage_doctors.php" class="card-link">
        <div class="management-card">
            <i class="fas fa-user-doctor"></i>
            <h3>Manage Doctors</h3>
            <p>Add, edit, delete and update doctor information.</p>
            <span class="manage-btn">Manage Doctors</span>
        </div>
        </a>

        <a href="manage_departments.php" class="card-link">
        <div class="management-card">
            <i class="fas fa-building"></i>
            <h3>Manage Departments</h3>
            <p>Manage hospital departments and their details.</p>
            <span class="manage-btn">Manage Departments</span>
        </div>
        </a>

        <a href="manage_appointment.php" class="card-link">
        <div class="management-card">
            <i class="fas fa-calendar-alt"></i>
            <h3>Manage Appointments</h3>
            <p>View and manage patient appointment requests.</p>
            <span class="manage-btn">Manage Appointments</span>
        </div>
        </a>

        <a href="manage_messages.php" class="card-link">
        <div class="management-card">
            <i class="fas fa-comments"></i>
            <h3>Manage Messages</h3>
            <p>View and respond to patient enquiries.</p>
            <span class="manage-btn">Manage Messages</span>
        </div>
        </a>

        <a href="manage_timings.php" class="card-link">
        <div class="management-card">
            <i class="fas fa-clock"></i>
            <h3>Manage OP Timings</h3>
            <p>Update hospital OPD timings and schedules.</p>
            <span class="manage-btn">Manage Timings</span>
        </div>
        </a>

        <a href="add_doctor.php" class="card-link">
        <div class="management-card">
            <i class="fas fa-user-plus"></i>
            <h3>Add New Doctor</h3>
            <p>Add a new doctor to the hospital information system.</p>
            <span class="manage-btn">Add Doctor</span>
        </div>
        </a>

    </section>

</main>

<footer class="admin-footer">
    <p>&copy; 2026 Government Hospital Information System. All Rights Reserved.</p>
</footer>

</body>
</html>
