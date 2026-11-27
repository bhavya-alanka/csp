<?php

require_once "db.php";

$sql = "SELECT * FROM departments";

$result = pg_query($conn, $sql);

if (!$result) {
    die("Failed to fetch departments.");
}

while ($row = pg_fetch_assoc($result)) {

    echo htmlspecialchars($row['department_name']) . "<br>";

}

?>