<?php

require_once "db.php";

$sql = "SELECT * FROM timings";

$result = pg_query($conn, $sql);

if (!$result) {
    die("Timings query failed.");
}

while ($row = pg_fetch_assoc($result)) {

    echo htmlspecialchars($row['department'])
        . " - "
        . htmlspecialchars($row['timing'])
        . "<br>";

}

?>