<?php

session_start();

require_once __DIR__ . "/php/db.php";

// Check admin login
if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

// Fetch OP timings
$sql = "SELECT * FROM timings ORDER BY timing_id ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Timings Query Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage OP Timings</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#eef5ff;
}

.admin-header{
    background:#1565c0;
    color:#fff;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.admin-header h1{
    margin:0;
}

.admin-nav{
    background:#0d47a1;
}

.admin-nav ul{
    list-style:none;
    display:flex;
    margin:0;
    padding:0;
}

.admin-nav ul li a{
    color:white;
    text-decoration:none;
    display:block;
    padding:15px 25px;
}

.admin-nav ul li a:hover{
    background:#1976d2;
}

.container{
    width:95%;
    margin:30px auto;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.add-btn{
    background:#28a745;
    color:white;
    text-decoration:none;
    padding:12px 18px;
    border-radius:5px;
    font-weight:bold;
}

.add-btn:hover{
    background:#218838;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
}

table th{
    background:#1565c0;
    color:white;
    padding:15px;
}

table td{
    text-align:center;
    padding:15px;
    border-bottom:1px solid #ddd;
}

table tr:hover{
    background:#f5f9ff;
}

.edit-btn{
    background:#0d6efd;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

.delete-btn{
    background:#dc3545;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

.edit-btn:hover{
    background:#0b5ed7;
}

.delete-btn:hover{
    background:#bb2d3b;
}

footer{
    margin-top:40px;
    background:#1565c0;
    color:white;
    text-align:center;
    padding:15px;
}

</style>

</head>

<body>

<div class="admin-header">

<h1>

<i class="fa-solid fa-clock"></i>

Government Hospital Admin

</h1>

<div>

Welcome Admin

</div>

</div>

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

<div class="container">

<div class="top-bar">

<h2>

Manage OP Timings

</h2>

<a href="#" class="add-btn">

<i class="fa-solid fa-plus"></i>

Add Timing

</a>

</div>

<table>

<tr>
    <th>ID</th>
    <th>Department</th>
    <th>Doctor</th>
    <th>Working Days</th>
    <th>OP Timing</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo htmlspecialchars($row['timing_id']); ?></td>

    <td><?php echo htmlspecialchars($row['department']); ?></td>

    <td><?php echo htmlspecialchars($row['doctor']); ?></td>

    <td><?php echo htmlspecialchars($row['days']); ?></td>

    <td><?php echo htmlspecialchars($row['timing']); ?></td>

    <td>
        <a href="edit_timing.php?id=<?php echo $row['timing_id']; ?>"
   class="edit-btn">
   <i class="fa-solid fa-pen-to-square"></i> Edit
</a>

        <a href="delete_timing.php?id=<?php echo $row['timing_id']; ?>"
           onclick="return confirm('Are you sure you want to delete?')">
            Delete
        </a>
    </td>

</tr>

<?php 
} ?>

</table>

</div>

<footer>

© 2026 Government Hospital Information System

</footer>

</body>

</html> 