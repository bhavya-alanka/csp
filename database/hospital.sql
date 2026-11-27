-- ==========================================
-- Government Hospital Information System
-- Database : PostgreSQL (hospital_db)
-- ==========================================

-- ==========================================
-- ADMIN TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS admin (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password)
VALUES ('admin', 'admin123')
ON CONFLICT (username) DO NOTHING;

-- ==========================================
-- DOCTORS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS doctors (
    doctor_id SERIAL PRIMARY KEY,
    doctor_name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    experience VARCHAR(50) NOT NULL,
    image VARCHAR(255) DEFAULT '',
    status VARCHAR(50) NOT NULL DEFAULT 'On Duty'
);

INSERT INTO doctors (doctor_name, department, experience, image, status)
SELECT * FROM (VALUES
    ('Dr. Balakrishna', 'General Medicine', '15 Years', 'doctor1.jpg', 'On Duty'),
    ('Dr. Swarajalaxmi', 'Gynaecology', '12 Years', 'doctor2.jpg', 'On Duty'),
    ('Dr. Aiswaraya Rajalaxmi', 'General Surgery', '10 Years', 'doctor3.jpg', 'On Duty'),
    ('Dr. Jhansi', 'Dental', '8 Years', 'doctor4.jpg', 'On Duty'),
    ('Dr. Rameshnaidu', 'Pediatrics', '14 Years', 'doctor5.jpg', 'On Duty'),
    ('Dr. Sharath Chandra', 'Anesthesia', '11 Years', 'doctor6.jpg', 'On Duty'),
    ('Dr. Niharika Sri', 'NCD Clinic', '9 Years', 'doctor7.jpg', 'On Duty')
) AS v(doctor_name, department, experience, image, status)
WHERE NOT EXISTS (SELECT 1 FROM doctors);

-- ==========================================
-- DEPARTMENTS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS departments (
    department_id SERIAL PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL,
    doctor_name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) DEFAULT ''
);

INSERT INTO departments (department_name, doctor_name, description, image)
SELECT * FROM (VALUES
    ('General Medicine', 'Dr. Balakrishna', 'Treatment for common diseases.', 'general-medicine.jpg'),
    ('Gynaecology', 'Dr. Swarajalaxmi', 'Women Healthcare Services.', 'gynecology.jpg'),
    ('General Surgery', 'Dr. Aiswaraya Rajalaxmi', 'Surgical Procedures.', 'surgery.jpg'),
    ('Dental', 'Dr. Jhansi', 'Dental Care and Treatment.', 'dental.jpg'),
    ('Pediatrics', 'Dr. Rameshnaidu', 'Child Healthcare.', 'pediatrics.jpg'),
    ('Anesthesia', 'Dr. Sharath Chandra', 'Anesthesia Services.', 'anesthesia.jpg'),
    ('NCD Clinic', 'Dr. Niharika Sri', 'Non Communicable Disease Clinic.', 'ncd.jpg')
) AS v(department_name, doctor_name, description, image)
WHERE NOT EXISTS (SELECT 1 FROM departments);

-- ==========================================
-- OP TIMINGS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS timings (
    timing_id SERIAL PRIMARY KEY,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    days VARCHAR(100) NOT NULL,
    timing VARCHAR(100) NOT NULL
);

INSERT INTO timings (department, doctor, days, timing)
SELECT * FROM (VALUES
    ('General Medicine', 'Dr. Balakrishna', 'Monday-Saturday', '09:00 AM - 05:00 PM'),
    ('Gynaecology', 'Dr. Swarajalaxmi', 'Monday-Saturday', '10:00 AM - 02:00 PM'),
    ('General Surgery', 'Dr. Aiswaraya Rajalaxmi', 'Monday-Saturday', '09:00 AM - 01:00 PM'),
    ('Dental', 'Dr. Jhansi', 'Monday-Saturday', '10:00 AM - 04:00 PM'),
    ('Pediatrics', 'Dr. Rameshnaidu', 'Monday-Saturday', '09:00 AM - 03:00 PM'),
    ('Anesthesia', 'Dr. Sharath Chandra', 'Monday-Saturday', '08:00 AM - 04:00 PM'),
    ('NCD Clinic', 'Dr. Niharika Sri', 'Monday-Friday', '09:00 AM - 01:00 PM')
) AS v(department, doctor, days, timing)
WHERE NOT EXISTS (SELECT 1 FROM timings);

-- ==========================================
-- APPOINTMENTS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS appointments (
    appointment_id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender VARCHAR(20) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    address TEXT,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Pending'
);

-- ==========================================
-- CONTACT TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS contact_messages (
    message_id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================
-- USERS TABLE
-- ==========================================

CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'admin'
);
