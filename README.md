# Government Hospital Information System

A responsive bilingual (English & Telugu) web application for managing hospital services, specialist doctors, departments, outpatient (OP) timings, online appointment booking, appointment status tracking, and an administrator control panel.

## Features

### Patient & Public Portal
- **Home (`index.html`)**: Hero overview, quick hospital highlights strip, navigable service cards, doctor & department cards, OP timings preview, 24×7 emergency section (`108`), OPD guidelines & FAQ accordion, and contact info.
- **Doctors (`doctors.html`)**: Real-time search bar, department filter pills, live duty badges (`On Duty` / `Leave`) loaded via `php/api_doctors.php`, and click-to-book card navigation with pre-filled doctor and department.
- **Departments (`departments.html`)**: Searchable department cards with unit doctors and one-click appointment prefill.
- **OP Timings (`timings.html`)**: Filterable outpatient consultation schedule by department, doctor, or day.
- **Book Appointment (`appointment.html`)**: Client-side validation (`js/validation.js`), past-date prevention, automatic Department ↔ Doctor sync (`js/script.js`), and a printable booking confirmation receipt (`php/appointment.php`) with Booking Reference ID (`#GH-<id>`).
- **Track Appointment Status (`appointment-status.html`)**: Live appointment status lookup (`Pending`, `Accepted`, `Rejected`) by 10-digit mobile number or Booking Reference ID (`php/check_status.php`).
- **Contact Us (`contact.html`)**: Hospital contact details, location map, and patient enquiry form (`php/contact.php`).

### Telugu Portal (`తెలుగు`)
- Full Telugu navigation across `telugu.html`, `telugu-doctors.html`, `telugu-departments.html`, `telugu-timings.html`, and `telugu-appointment.html`.

### Administrator Portal
- **Login & Dashboard (`admin-login.html`, `admin-dashboard.php`)**: Session-protected admin portal showing live counts for doctors, departments, appointments, and messages.
- **Full CRUD Management**:
  - Doctors (`manage_doctors.php`, `add_doctor.php`, `edit_doctor.php`, `delete_doctor.php`) with search and `On Duty` / `Leave` status.
  - Departments (`manage_departments.php`, `add_department.php`, `edit_department.php`, `delete_department.php`).
  - OP Timings (`manage_timings.php`, `add_timing.php`, `edit_timing.php`, `delete_timing.php`).
  - Appointments (`manage_appointment.php`, `delete_appointment.php`) with search, status filter (`All` / `Pending` / `Accepted` / `Rejected`), Accept/Reject actions, and print view.
  - Patient Messages (`manage_messages.php`).

## Tech Stack
- **Frontend**: HTML5, CSS3 (`css/style.css`, `css/responsive.css`), Vanilla JavaScript (`js/script.js`, `js/validation.js`), Font Awesome 6
- **Backend**: PHP 8.x
- **Database**: PostgreSQL (`database/hospital.sql`) via `DATABASE_URL` in production, with automatic local SQLite (`pdo_sqlite`) fallback in `php/db.php` when `DATABASE_URL` is not set
- **Deployment**: Docker (`Dockerfile` configured for Apache + `pgsql` / `pdo_pgsql` on port `10000`)

## Getting Started

### Option 1: Run Locally with PHP (Zero External DB Setup)
Requires PHP 8+ with `pdo_sqlite` enabled (e.g., XAMPP). When `DATABASE_URL` is unset, `php/db.php` automatically initializes `database/hospital_local.sqlite` with seed data.

```powershell
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/index.html`.

### Option 2: Run with Docker + PostgreSQL
```powershell
docker network create hospital-net

docker run -d --name hospital-db --network hospital-net `
  -e POSTGRES_USER=postgres -e POSTGRES_PASSWORD=postgres -e POSTGRES_DB=hospital_db `
  -p 5432:5432 postgres:16

Get-Content .\database\hospital.sql | docker exec -i hospital-db psql -U postgres -d hospital_db

docker build -t hospital-app .
docker run -d --name hospital-web --network hospital-net `
  -p 10000:10000 `
  -e DATABASE_URL="postgresql://postgres:postgres@hospital-db:5432/hospital_db" `
  hospital-app
```

Open `http://localhost:10000/index.html`.

## Default Admin Credentials
- **URL**: `/admin-login.html`
- **Username**: `admin`
- **Password**: `admin123`
