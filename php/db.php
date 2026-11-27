<?php

// Connect to Render PostgreSQL database when DATABASE_URL is configured
$database_url = getenv("DATABASE_URL");

if ($database_url && function_exists("pg_connect")) {
    $conn = pg_connect($database_url);

    if (!$conn) {
        die("Database Connection Failed.");
    }
    return;
}

// Local development fallback using SQLite when PostgreSQL is not configured
if ($database_url && !function_exists("pg_connect")) {
    die("PostgreSQL PHP extension (pgsql) is required when DATABASE_URL is set.");
}

if (!class_exists("PDO") || !in_array("sqlite", PDO::getAvailableDrivers(), true)) {
    die("Database configuration is missing (set DATABASE_URL or enable pdo_sqlite).");
}

class LocalPgResult
{
    public array $rows;
    public int $pos = 0;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }
}

class LocalPgConn
{
    public PDO $pdo;
    public string $lastError = "";

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
}

function initLocalHospitalSqlite(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admin (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        );

        CREATE TABLE IF NOT EXISTS doctors (
            doctor_id INTEGER PRIMARY KEY AUTOINCREMENT,
            doctor_name VARCHAR(100) NOT NULL,
            department VARCHAR(100) NOT NULL,
            experience VARCHAR(50) NOT NULL,
            image VARCHAR(255) DEFAULT '',
            status VARCHAR(50) NOT NULL DEFAULT 'On Duty'
        );

        CREATE TABLE IF NOT EXISTS departments (
            department_id INTEGER PRIMARY KEY AUTOINCREMENT,
            department_name VARCHAR(100) NOT NULL,
            doctor_name VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            image VARCHAR(255) DEFAULT ''
        );

        CREATE TABLE IF NOT EXISTS timings (
            timing_id INTEGER PRIMARY KEY AUTOINCREMENT,
            department VARCHAR(100) NOT NULL,
            doctor VARCHAR(100) NOT NULL,
            days VARCHAR(100) NOT NULL,
            timing VARCHAR(100) NOT NULL
        );

        CREATE TABLE IF NOT EXISTS appointments (
            appointment_id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(100) NOT NULL,
            age INTEGER NOT NULL,
            gender VARCHAR(20) NOT NULL,
            mobile VARCHAR(20) NOT NULL,
            address TEXT,
            department VARCHAR(100) NOT NULL,
            doctor VARCHAR(100) NOT NULL,
            appointment_date DATE NOT NULL,
            appointment_time TIME NOT NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'Pending'
        );

        CREATE TABLE IF NOT EXISTS contact_messages (
            message_id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            mobile VARCHAR(20) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(50) NOT NULL DEFAULT 'admin'
        );
    ");

    if ((int)$pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO admin (username, password) VALUES ('admin', 'admin123')");
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO doctors (doctor_name, department, experience, image, status) VALUES
            ('Dr. Balakrishna', 'General Medicine', '15 Years', 'doctor1.jpg', 'On Duty'),
            ('Dr. Swarajalaxmi', 'Gynaecology', '12 Years', 'doctor2.jpg', 'On Duty'),
            ('Dr. Aiswaraya Rajalaxmi', 'General Surgery', '10 Years', 'doctor3.jpg', 'On Duty'),
            ('Dr. Jhansi', 'Dental', '8 Years', 'doctor4.jpg', 'On Duty'),
            ('Dr. Rameshnaidu', 'Pediatrics', '14 Years', 'doctor5.jpg', 'On Duty'),
            ('Dr. Sharath Chandra', 'Anesthesia', '11 Years', 'doctor6.jpg', 'On Duty'),
            ('Dr. Niharika Sri', 'NCD Clinic', '9 Years', 'doctor7.jpg', 'On Duty')
        ");
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO departments (department_name, doctor_name, description, image) VALUES
            ('General Medicine', 'Dr. Balakrishna', 'Treatment for common diseases.', 'general-medicine.jpg'),
            ('Gynaecology', 'Dr. Swarajalaxmi', 'Women Healthcare Services.', 'gynecology.jpg'),
            ('General Surgery', 'Dr. Aiswaraya Rajalaxmi', 'Surgical Procedures.', 'surgery.jpg'),
            ('Dental', 'Dr. Jhansi', 'Dental Care and Treatment.', 'dental.jpg'),
            ('Pediatrics', 'Dr. Rameshnaidu', 'Child Healthcare.', 'pediatrics.jpg'),
            ('Anesthesia', 'Dr. Sharath Chandra', 'Anesthesia Services.', 'anesthesia.jpg'),
            ('NCD Clinic', 'Dr. Niharika Sri', 'Non Communicable Disease Clinic.', 'ncd.jpg')
        ");
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM timings")->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO timings (department, doctor, days, timing) VALUES
            ('General Medicine', 'Dr. Balakrishna', 'Monday-Saturday', '09:00 AM - 05:00 PM'),
            ('Gynaecology', 'Dr. Swarajalaxmi', 'Monday-Saturday', '10:00 AM - 02:00 PM'),
            ('General Surgery', 'Dr. Aiswaraya Rajalaxmi', 'Monday-Saturday', '09:00 AM - 01:00 PM'),
            ('Dental', 'Dr. Jhansi', 'Monday-Saturday', '10:00 AM - 04:00 PM'),
            ('Pediatrics', 'Dr. Rameshnaidu', 'Monday-Saturday', '09:00 AM - 03:00 PM'),
            ('Anesthesia', 'Dr. Sharath Chandra', 'Monday-Saturday', '08:00 AM - 04:00 PM'),
            ('NCD Clinic', 'Dr. Niharika Sri', 'Monday-Friday', '09:00 AM - 01:00 PM')
        ");
    }
}

$sqlitePath = dirname(__DIR__) . "/database/hospital_local.sqlite";
$pdo = new PDO("sqlite:" . $sqlitePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
initLocalHospitalSqlite($pdo);
$conn = new LocalPgConn($pdo);

if (!function_exists("pg_query")) {
    function pg_query($conn, string $query)
    {
        return pg_query_params($conn, $query, []);
    }

    function pg_query_params($conn, string $query, array $params)
    {
        try {
            $bound = [];
            $converted = preg_replace_callback('/\$(\d+)/', function ($m) use ($params, &$bound) {
                $idx = (int)$m[1] - 1;
                $bound[] = $params[$idx] ?? null;
                return '?';
            }, $query);
            $converted = preg_replace('/\bILIKE\b/i', 'LIKE', $converted);

            $stmt = $conn->pdo->prepare($converted);
            $stmt->execute($bound);
            $rows = $stmt->columnCount() > 0 ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
            $conn->lastError = "";
            return new LocalPgResult($rows);
        } catch (Throwable $e) {
            $conn->lastError = $e->getMessage();
            return false;
        }
    }

    function pg_fetch_assoc($result)
    {
        if (!($result instanceof LocalPgResult)) {
            return false;
        }
        if ($result->pos >= count($result->rows)) {
            return false;
        }
        return $result->rows[$result->pos++];
    }

    function pg_num_rows($result): int
    {
        return ($result instanceof LocalPgResult) ? count($result->rows) : 0;
    }

    function pg_free_result($result): bool
    {
        return true;
    }

    function pg_last_error($conn): string
    {
        return ($conn instanceof LocalPgConn) ? $conn->lastError : "";
    }

    function pg_close($conn): bool
    {
        return true;
    }
}
?>
