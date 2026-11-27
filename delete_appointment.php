
<?php

include "db.php";

if (isset($_GET['id']) && ctype_digit($_GET['id'])) {

    $id = (int) $_GET['id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM appointments WHERE appointment_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        header("Location: manage_appointments.php");
        exit();

    } else {

        echo "Error deleting appointment.";

    }

} else {

    header("Location: manage_appointments.php");
    exit();

}

?>
