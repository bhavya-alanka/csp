<?php

require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../appointment.html");
    exit();
}

$name = trim($_POST['name'] ?? '');
$age = (int)($_POST['age'] ?? 0);
$gender = trim($_POST['gender'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$address = trim($_POST['address'] ?? '');
$department = trim($_POST['department'] ?? '');
$doctor = trim($_POST['doctor'] ?? '');
$date = trim($_POST['date'] ?? '');
$time = trim($_POST['time'] ?? '');

$referer = $_SERVER['HTTP_REFERER'] ?? '';
$redirectPage = (strpos($referer, 'telugu-appointment.html') !== false)
    ? '../telugu-appointment.html'
    : '../appointment.html';

if (
    $name === '' ||
    $age <= 0 ||
    $gender === '' ||
    !preg_match('/^\d{10}$/', $mobile) ||
    $department === '' ||
    $doctor === '' ||
    $date === '' ||
    $time === ''
) {
    echo "<script>
    alert('Please enter valid appointment details.');
    window.location='" . $redirectPage . "';
    </script>";
    exit();
}

$sql = "INSERT INTO appointments
(name, age, gender, mobile, address, department, doctor, appointment_date, appointment_time)
VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9)";

$result = pg_query_params(
    $conn,
    $sql,
    [
        $name,
        $age,
        $gender,
        $mobile,
        $address,
        $department,
        $doctor,
        $date,
        $time
    ]
);

if (!$result) {
    echo "<script>
    alert('Appointment booking failed.');
    window.location='" . $redirectPage . "';
    </script>";
    exit();
}

$idRes = pg_query_params(
    $conn,
    "SELECT appointment_id, status FROM appointments WHERE mobile = $1 ORDER BY appointment_id DESC LIMIT 1",
    [$mobile]
);
$idRow = $idRes ? pg_fetch_assoc($idRes) : null;
$bookingId = $idRow['appointment_id'] ?? 'N/A';
$status = $idRow['status'] ?? 'Pending';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointment Confirmed | Government Hospital</title>
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/responsive.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
.receipt-box {
    max-width: 680px;
    margin: 50px auto;
    background: rgba(255,255,255,0.96);
    border-radius: 18px;
    padding: 36px;
    box-shadow: 0 14px 36px rgba(13,71,161,0.14);
    border: 1px solid #dce8f6;
}
.receipt-header {
    text-align: center;
    margin-bottom: 24px;
}
.receipt-header i {
    font-size: 52px;
    color: #2e7d32;
    margin-bottom: 12px;
}
.receipt-header h1 {
    color: #0d47a1;
    font-size: 28px;
}
.receipt-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin: 24px 0;
    background: #f5f9ff;
    padding: 20px;
    border-radius: 12px;
}
.receipt-item strong {
    display: block;
    font-size: 12.5px;
    color: #5b6b80;
    text-transform: uppercase;
}
.receipt-item span {
    font-size: 15.5px;
    font-weight: 600;
    color: #0f172a;
}
.receipt-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-top: 24px;
}
@media print {
    .receipt-actions { display: none; }
}
@media (max-width: 600px) {
    .receipt-grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>
<div class="container">
    <div class="receipt-box">
        <div class="receipt-header">
            <i class="fa-solid fa-circle-check"></i>
            <h1>Appointment Booked Successfully</h1>
            <p>Please save your Booking ID to track your appointment status.</p>
        </div>

        <div class="receipt-grid">
            <div class="receipt-item">
                <strong>Booking Reference ID</strong>
                <span>#GH-<?php echo htmlspecialchars((string)$bookingId); ?></span>
            </div>
            <div class="receipt-item">
                <strong>Current Status</strong>
                <span><?php echo htmlspecialchars($status); ?></span>
            </div>
            <div class="receipt-item">
                <strong>Patient Name</strong>
                <span><?php echo htmlspecialchars($name); ?> (<?php echo (int)$age; ?> / <?php echo htmlspecialchars($gender); ?>)</span>
            </div>
            <div class="receipt-item">
                <strong>Mobile Number</strong>
                <span><?php echo htmlspecialchars($mobile); ?></span>
            </div>
            <div class="receipt-item">
                <strong>Department</strong>
                <span><?php echo htmlspecialchars($department); ?></span>
            </div>
            <div class="receipt-item">
                <strong>Doctor</strong>
                <span><?php echo htmlspecialchars($doctor); ?></span>
            </div>
            <div class="receipt-item">
                <strong>Appointment Date</strong>
                <span><?php echo htmlspecialchars($date); ?></span>
            </div>
            <div class="receipt-item">
                <strong>Appointment Time</strong>
                <span><?php echo htmlspecialchars($time); ?></span>
            </div>
        </div>

        <div class="receipt-actions">
            <button type="button" class="btn blue" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print Slip
            </button>
            <a href="../appointment-status.html?q=<?php echo urlencode($mobile); ?>" class="btn green">
                <i class="fa-solid fa-magnifying-glass"></i> Track Status
            </a>
            <a href="<?php echo htmlspecialchars($redirectPage); ?>" class="btn cyan">
                <i class="fa-solid fa-calendar-plus"></i> Book Another
            </a>
            <a href="../index.html" class="btn navy">
                <i class="fa-solid fa-house"></i> Home
            </a>
        </div>
    </div>
</div>
</body>
</html>
