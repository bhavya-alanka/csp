
<?php

session_start();

require_once __DIR__ . "/php/db.php";

// Check admin session
if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

// Fetch messages
$sql = "SELECT * FROM contact_messages";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Query Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Messages | Government Hospital</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #eef5ff;
    font-family: Arial, sans-serif;
}

.admin-header {
    background: #1565c0;
    color: white;
    padding: 20px 4%;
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
    padding: 15px 22px;
}

.admin-nav ul li a:hover {
    background: #1976d2;
}

.container {
    width: 95%;
    margin: 35px auto;
    overflow-x: auto;
}

.container h2 {
    color: #1565c0;
    margin-bottom: 25px;
}

table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 8px 20px rgba(0,0,0,.1);
}

table th {
    background: #1565c0;
    color: white;
    padding: 16px;
}

table td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

table tr:hover {
    background: #f5f9ff;
}

.delete-btn {
    background: #dc3545;
    color: white;
    padding: 8px 14px;
    text-decoration: none;
    border-radius: 5px;
}

.empty-message {
    padding: 25px;
    text-align: center;
    color: #777;
}

footer {
    margin-top: 40px;
    background: #1565c0;
    color: white;
    text-align: center;
    padding: 18px;
}

@media(max-width:600px) {

    .admin-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

}

</style>

</head>

<body>

<!-- HEADER -->

<header class="admin-header">

    <h1>
        <i class="fa-solid fa-hospital"></i>
        Government Hospital Admin
    </h1>

    <div>
        Welcome <?php echo htmlspecialchars($_SESSION["admin"]); ?>
    </div>

</header>


<!-- NAVIGATION -->

<nav class="admin-nav">

<ul>

    <li><a href="admin-dashboard.php">Dashboard</a></li>

    <li><a href="manage_doctors.php">Doctors</a></li>

    <li><a href="manage_departments.php">Departments</a></li>

    <li><a href="manage_timings.php">Timings</a></li>

    <li><a href="manage_appointment.php">Appointments</a></li>

    <li><a href="manage_messages.php">Messages</a></li>

    <li><a href="php/logout.php">Logout</a></li>

</ul>

</nav>


<!-- MESSAGES -->

<div class="container">

    <h2>
        <i class="fa-solid fa-envelope"></i>
        Manage Patient Messages
    </h2>

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Message</th>
                <th>Created At</th>
            </tr>

        </thead>

        <tbody>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>
                        <?php
                        echo htmlspecialchars((string)($row["message_id"] ?? $row["id"] ?? ""));
                        ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["name"] ?? ""); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["email"] ?? ""); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["mobile"] ?? $row["phone"] ?? ""); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["message"] ?? ""); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["created_at"] ?? ""); ?>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="6" class="empty-message">
                    No patient messages available.
                </td>
            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>


<!-- FOOTER -->

<footer>

    <p>
        &copy; 2026 Government Hospital Information System.
        All Rights Reserved.
    </p>

</footer>

</body>
</html>

<?php
mysqli_free_result($result);
mysqli_close($conn);
?>
