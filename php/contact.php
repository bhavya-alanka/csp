<?php

require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../contact.html");
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $mobile === '' || $message === '') {
    echo "<script>
    alert('Please fill all required fields.');
    window.location='../contact.html';
    </script>";
    exit();
}

$sql = "INSERT INTO contact_messages (name, email, mobile, message) VALUES ($1, $2, $3, $4)";

$result = pg_query_params($conn, $sql, [$name, $email, $mobile, $message]);

if ($result) {
    echo "<script>
    alert('Message Sent Successfully');
    window.location='../contact.html';
    </script>";
} else {
    echo "<script>
    alert('Failed to send message. Please try again.');
    window.location='../contact.html';
    </script>";
}

?>
