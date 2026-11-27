<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/db.php";

$query = trim($_GET["q"] ?? "");

if ($query === "") {
    echo json_encode(["appointments" => []]);
    exit();
}

// Strip optional #GH- prefix if user enters #GH-12
$normalizedId = preg_replace('/^#?GH-/i', '', $query);

if (ctype_digit($normalizedId) && strlen($normalizedId) < 10) {
    $sql = "SELECT appointment_id, name, department, doctor, appointment_date, appointment_time, status
            FROM appointments
            WHERE appointment_id = $1 OR mobile = $2
            ORDER BY appointment_id DESC";
    $result = pg_query_params($conn, $sql, [(int)$normalizedId, $query]);
} else {
    $sql = "SELECT appointment_id, name, department, doctor, appointment_date, appointment_time, status
            FROM appointments
            WHERE mobile = $1
            ORDER BY appointment_id DESC";
    $result = pg_query_params($conn, $sql, [$query]);
}

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Unable to fetch appointment status."]);
    exit();
}

$rows = [];
while ($row = pg_fetch_assoc($result)) {
    $rows[] = [
        "appointment_id" => (int)$row["appointment_id"],
        "name" => $row["name"],
        "department" => $row["department"],
        "doctor" => $row["doctor"],
        "appointment_date" => $row["appointment_date"],
        "appointment_time" => $row["appointment_time"],
        "status" => $row["status"] ?? "Pending"
    ];
}

echo json_encode(["appointments" => $rows]);

