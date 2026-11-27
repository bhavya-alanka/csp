<?php

require_once "db.php";

$sql = "SELECT * FROM departments";

$result = pg_query($conn, $sql);

if (!$result) {
    die("Departments query failed.");
}

while ($row = pg_fetch_assoc($result)) {

    echo htmlspecialchars($row['department_name']) . "<br>";

}

?>