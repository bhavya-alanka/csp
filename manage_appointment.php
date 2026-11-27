<?php

session_start();

require_once __DIR__ . "/php/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

// Accept or reject appointment
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_status'])) {

    $appointment_id = (int)($_POST['appointment_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, ['Accepted', 'Rejected'], true)) {

        $sql = "UPDATE appointments
                SET status = $1
                WHERE appointment_id = $2";

        $result = pg_query_params(
            $conn,
            $sql,
            [$status, $appointment_id]
        );

        if ($result) {
            header("Location: manage_appointment.php");
            exit();
        }

        die("Status update failed.");
    }
}

// Filter & search appointments
$search = trim($_GET['search'] ?? '');
$filterStatus = trim($_GET['status'] ?? 'All');
$allowedStatuses = ['All', 'Pending', 'Accepted', 'Rejected'];
if (!in_array($filterStatus, $allowedStatuses, true)) {
    $filterStatus = 'All';
}

$conditions = [];
$params = [];
$paramIndex = 1;

if ($filterStatus !== 'All') {
    $conditions[] = "status = $" . $paramIndex;
    $params[] = $filterStatus;
    $paramIndex++;
}

if ($search !== '') {
    $likeParam = '$' . $paramIndex;
    $conditions[] = "(name ILIKE $likeParam OR mobile ILIKE $likeParam OR department ILIKE $likeParam OR doctor ILIKE $likeParam)";
    $params[] = '%' . $search . '%';
    $paramIndex++;
}

$sql = "SELECT * FROM appointments";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY appointment_id DESC";

$result = empty($params)
    ? pg_query($conn, $sql)
    : pg_query_params($conn, $sql, $params);

if (!$result) {
    die("Appointment query failed.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Appointments</title>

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
    font-size: 26px;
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

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 20px;
}

.toolbar h2 {
    color: #0d47a1;
    margin: 0;
}

.filter-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.filter-controls input,
.filter-controls select {
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    background: #fff;
}

.filter-controls button,
.print-btn {
    background: #1565c0;
    color: #fff;
    border: none;
    padding: 9px 15px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}

.print-btn {
    background: #2e7d32;
}

table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 8px 20px rgba(0,0,0,.1);
}

table th {
    background: #1565c0;
    color: white;
    padding: 15px;
}

table td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

table tr:hover {
    background: #f5f9ff;
}

/* STATUS */

.status {
    padding: 9px 15px;
    border-radius: 5px;
    color: white;
    display: inline-block;
    font-weight: bold;
}

.pending {
    background: #f0ad4e;
}

.accepted {
    background: #28a745;
}

.rejected {
    background: #dc3545;
}

/* ACTION BUTTONS */

.action-form {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.accept-btn {
    background: #28a745;
    color: white;
    border: none;
    padding: 9px 13px;
    border-radius: 5px;
    cursor: pointer;
}

.reject-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 9px 13px;
    border-radius: 5px;
    cursor: pointer;
}

.accept-btn:hover {
    background: #218838;
}

.reject-btn:hover {
    background: #bb2d3b;
}

.no-data {
    text-align: center;
    padding: 25px;
    color: #666;
}

footer {
    margin-top: 40px;
    background: #1565c0;
    color: white;
    text-align: center;
    padding: 15px;
}

@media print {
    .admin-nav, .filter-controls, .action-form, footer { display: none !important; }
}

@media(max-width: 768px) {

    .admin-header {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }

    .admin-nav ul {
        flex-direction: column;
    }

}

</style>

</head>

<body>

<!-- HEADER -->

<div class="admin-header">

    <h1>
        <i class="fa-solid fa-calendar-check"></i>
        Government Hospital Admin
    </h1>

    <div>Welcome <?php echo htmlspecialchars($_SESSION["admin"]); ?></div>

</div>


<!-- NAVIGATION -->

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


<!-- APPOINTMENT MANAGEMENT -->

<div class="container">

<div class="toolbar">
    <h2>
        <i class="fa-solid fa-calendar-days"></i>
        Appointment Management
    </h2>

    <form method="GET" class="filter-controls">
        <input type="text" name="search" placeholder="Search patient, mobile, doctor..." value="<?php echo htmlspecialchars($search); ?>">
        <select name="status">
            <?php foreach ($allowedStatuses as $st): ?>
                <option value="<?php echo htmlspecialchars($st); ?>" <?php echo ($filterStatus === $st) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($st); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
        <button type="button" class="print-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
    </form>
</div>

<table>

<tr>

    <th>ID</th>
    <th>Patient</th>
    <th>Mobile</th>
    <th>Department</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Action</th>

</tr>

<?php

if (pg_num_rows($result) > 0) {

    while ($row = pg_fetch_assoc($result)) {

        $current_status = $row['status'] ?? 'Pending';

        $status_class = strtolower($current_status);

?>

<tr>

    <td>
        #GH-<?php echo htmlspecialchars((string)$row['appointment_id']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['name']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['mobile']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['department']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['doctor']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['appointment_date']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['appointment_time']); ?>
    </td>

    <!-- STATUS -->

    <td>

        <span class="status <?php echo htmlspecialchars($status_class); ?>">

            <?php echo htmlspecialchars($current_status); ?>

        </span>

    </td>

    <!-- ACTION BUTTONS -->

    <td>

        <form method="POST" class="action-form">

            <input type="hidden"
                   name="appointment_id"
                   value="<?php echo (int)$row['appointment_id']; ?>">

            <button type="submit"
                    name="update_status"
                    value="1"
                    class="accept-btn"
                    onclick="this.form.status.value='Accepted'; return confirm('Accept this appointment?')">

                <i class="fa-solid fa-check"></i>
                Accept

            </button>

            <button type="submit"
                    name="update_status"
                    value="1"
                    class="reject-btn"
                    onclick="this.form.status.value='Rejected'; return confirm('Reject this appointment?')">

                <i class="fa-solid fa-xmark"></i>
                Reject

            </button>

            <input type="hidden" name="status" value="">

            <a href="delete_appointment.php?id=<?php echo urlencode((string)$row['appointment_id']); ?>"
               class="reject-btn"
               style="text-decoration:none;display:inline-block;"
               onclick="return confirm('Delete this appointment?')">
                <i class="fa-solid fa-trash"></i>
                Delete
            </a>

        </form>

    </td>

</tr>

<?php

    }

} else {

?>

<tr>

    <td colspan="9" class="no-data">
        No Appointments Found
    </td>

</tr>

<?php

}

?>

</table>

</div>


<!-- FOOTER -->

<footer>

    © 2026 Government Hospital Information System

</footer>

</body>

</html>
