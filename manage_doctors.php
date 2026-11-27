<?php

session_start();

require_once __DIR__ . "/php/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

$sql = "SELECT * FROM doctors ORDER BY doctor_id ASC";

if (isset($_GET['search']) && trim($_GET['search']) !== "") {

    $search = trim($_GET['search']);

    $sql = "SELECT * FROM doctors
            WHERE doctor_name ILIKE $1
            OR department ILIKE $1
            ORDER BY doctor_id ASC";

    $result = pg_query_params(
        $conn,
        $sql,
        ['%' . $search . '%']
    );

} else {

    $result = pg_query($conn, $sql);

}

if (!$result) {
    die("Database Query Error.");
}

function resolveDoctorImagePath($image)
{
    $image = trim((string)$image);
    if ($image === '') {
        return 'images/logo.png';
    }
    if (strpos($image, 'uploads/') === 0 || strpos($image, 'images/') === 0 || strpos($image, '/') === 0) {
        return $image;
    }
    return 'images/' . $image;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Doctors</title>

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
    color: #fff;
    padding: 20px 40px;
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
    margin: 30px auto;
    overflow-x: auto;
}

.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.top-bar h2 {
    color: #0d47a1;
    margin: 0;
}

.add-btn {
    background: #28a745;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}

.add-btn:hover {
    background: #218838;
}

.search-box form {
    display: flex;
    gap: 10px;
    max-width: 450px;
}

.search-box input {
    flex: 1;
    padding: 10px 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.search-box button {
    background: #1565c0;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 5px;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

table th {
    background: #1565c0;
    color: white;
    padding: 15px;
}

table td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.doctor-img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
}

.edit-btn {
    background: #ffc107;
    color: #000;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: bold;
    margin-right: 6px;
}

.delete-btn {
    background: #dc3545;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: bold;
}

.status-duty {
    background: #d4edda;
    color: #155724;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 13px;
}

.status-leave {
    background: #f8d7da;
    color: #721c24;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 13px;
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

<div class="admin-header">

<h1>
    <i class="fa-solid fa-user-doctor"></i>
    Government Hospital Admin
</h1>

<div>Welcome <?php echo htmlspecialchars($_SESSION["admin"]); ?></div>

</div>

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

<div class="container">

<div class="top-bar">

    <h2>Manage Doctors</h2>

    <a href="add_doctor.php" class="add-btn">
        <i class="fa-solid fa-plus"></i> Add Doctor
    </a>

</div>

<div class="search-box">

<form method="GET">

<input
    type="text"
    name="search"
    placeholder="Search Doctor"
    value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
>

<button type="submit">
    <i class="fa-solid fa-magnifying-glass"></i>
    Search
</button>

</form>

</div>

<br>

<table>

<tr>

<th>ID</th>
<th>Photo</th>
<th>Doctor Name</th>
<th>Department</th>
<th>Experience</th>
<th>Action</th>
<th>Status</th>

</tr>

<?php

if (pg_num_rows($result) > 0) {

    while ($row = pg_fetch_assoc($result)) {

?>

<tr>

<td>
    <?php echo htmlspecialchars((string)$row['doctor_id']); ?>
</td>

<td>

<img
    src="<?php echo htmlspecialchars(resolveDoctorImagePath($row['image'] ?? '')); ?>"
    class="doctor-img"
    alt="Doctor Photo"
>

</td>

<td>
    <?php echo htmlspecialchars($row['doctor_name']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['department']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['experience']); ?>
</td>

<td>

<a
    href="edit_doctor.php?id=<?php echo urlencode((string)$row['doctor_id']); ?>"
    class="edit-btn"
>
    <i class="fa-solid fa-pen-to-square"></i> Edit
</a>

<a
    href="delete_doctor.php?id=<?php echo urlencode((string)$row['doctor_id']); ?>"
    class="delete-btn"
    onclick="return confirm('Are you sure you want to delete this doctor?')"
>
    Delete
</a>

</td>

<td>

<?php

$status = $row['status'] ?? 'On Duty';

if ($status === 'Leave') {

    echo '<span class="status-leave">Leave</span>';

} else {

    echo '<span class="status-duty">On Duty</span>';

}

?>

</td>

</tr>

<?php
    }
} else {
?>

<tr>
    <td colspan="7">No Doctors Found</td>
</tr>

<?php
}
?>

</table>

</div>

<footer>
    © 2026 Government Hospital Information System
</footer>

</body>
</html>
