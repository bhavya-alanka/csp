<?php

session_start();

require_once __DIR__ . "/php/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin-login.html");
    exit();
}

if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {

    $id = (int) $_GET['id'];

    $result = pg_query_params(
        $conn,
        "DELETE FROM departments WHERE department_id = $1",
        [$id]
    );

    if ($result) {
        header("Location: manage_departments.php");
        exit();
    }

    echo "Error deleting department.";

} else {

    header("Location: manage_departments.php");
    exit();

}

?>

