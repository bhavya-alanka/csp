<?php

require_once "db.php";

$sql = "SELECT * FROM doctors";

$result = pg_query($conn, $sql);

if (!$result) {
    die("Doctors query failed.");
}

while ($row = pg_fetch_assoc($result)) {

    echo htmlspecialchars($row['doctor_name']) . "<br>";

}

?>