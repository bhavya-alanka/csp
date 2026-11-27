<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../appointment.html");
    exit();
}

$name       = $_POST['name'] ?? '';
$age        = $_POST['age'] ?? '';
$gender     = $_POST['gender'] ?? '';
$mobile     = $_POST['mobile'] ?? '';
$address    = $_POST['address'] ?? '';
$department = $_POST['department'] ?? '';
$doctor     = $_POST['doctor'] ?? '';
$date       = $_POST['date'] ?? '';
$time       = $_POST['time'] ?? '';

$sql = "INSERT INTO appointments
(name, age, gender, mobile, address, department, doctor, appointment_date, appointment_time)
VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9)";

$result = pg_query_params(
    $conn,
    $sql,
    [$name, $age, $gender, $mobile, $address, $department, $doctor, $date, $time]
);

if ($result) {

    echo "<script>
    alert('Appointment Booked Successfully');
    window.location='../appointment.html';
    </script>";

} else {

    echo "Appointment booking failed.";
}

?>