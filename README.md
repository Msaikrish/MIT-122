# Medicare Plus Hospital — Setup Guide

A PHP + MySQL Hospital Web Information System (Assignment-01).

## Stack
HTML, CSS, JavaScript, PHP, MySQL.

## Folder structure
```
index.php                 -> Home
about.php                 -> About
services.php              -> Services
doctors.php               -> Lists doctors from DB
contact.php               -> Contact info
register_patient.php      -> Form: store into `patients`
register_doctor.php       -> Form: store into `doctors`
appointments.php          -> Form: store into `appointments`
view_patients.php         -> Retrieve from `patients`
view_doctors.php          -> Retrieve from `doctors`
view_appointments.php     -> Retrieve `appointments` (joined with patient + doctor)

config/database.php       -> MySQL connection (mysqli)
includes/header.php       -> Shared navbar
includes/footer.php       -> Shared footer
sql/schema.sql            -> Database + 3 tables
css/style.css             -> Styling
images/                   -> Static assets
```

## Setup (XAMPP / WAMP)

1. Copy this folder into `C:\xampp\htdocs\medicare-plus` (or your `htdocs`).
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open phpMyAdmin → http://localhost/phpmyadmin
4. Click **Import** → choose `sql/schema.sql` → **Go**.
   (This creates the `medicare_plus` database with 3 tables and seed doctors.)
5. If your MySQL has a password, set it in `config/database.php` (`$DB_PASS`).
6. Visit: **http://localhost/medicare-plus/index.php**

## Modules (Assignment requirements)

| Requirement                  | Implementation                                  |
|------------------------------|--------------------------------------------------|
| 5–8 webpages                 | 11 PHP pages                                     |
| Min 3 DB tables              | `patients`, `doctors`, `appointments`            |
| Store data (PHP + MySQL)     | `register_patient.php`, `register_doctor.php`, `appointments.php` |
| Retrieve data                | `view_patients.php`, `view_doctors.php`, `view_appointments.php`, `doctors.php` |
| Real-world problem           | Hospital management system                       |

## Security note
All DB writes use **prepared statements** (`mysqli_prepare` + `bind_param`)
to prevent SQL injection. All output is escaped with `htmlspecialchars()`
to prevent XSS.

## Proposal blurb
- **Problem:** Manual hospital record-keeping is slow and error-prone.
- **Solution:** Web-based hospital management system to register patients,
  doctors, and book appointments online.
- **Tools:** HTML, CSS, JavaScript, PHP, MySQL.
- **Methodology:** Agile (incremental modules per sprint).
