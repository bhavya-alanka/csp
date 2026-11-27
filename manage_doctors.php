<?php

session_start();

require_once __DIR__ . "/php/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

$sql = "SELECT * FROM doctors";

if (isset($_GET['search']) && $_GET['search'] !== "") {

    $search = trim($_GET['search']);

    $sql = "SELECT * FROM doctors
            WHERE doctor_name ILIKE $1
            OR department ILIKE $1";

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

?>