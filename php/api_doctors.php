<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/db.php";

$result = pg_query($conn, "SELECT doctor_id, doctor_name, department, experience, status FROM doctors ORDER BY doctor_id ASC");

if (!$result) {
    http_response_code(500);
    echo json_encode(["doctors" => []]);
    exit();
}

$doctors = [];
while ($row = pg_fetch_assoc($result)) {
    $doctors[] = [
        "doctor_id" => (int)$row["doctor_id"],
        "doctor_name" => $row["doctor_name"],
        "department" => $row["department"],
        "experience" => $row["experience"],
        "status" => $row["status"] ?? "On Duty"
    ];
}

echo json_encode(["doctors" => $doctors]);

