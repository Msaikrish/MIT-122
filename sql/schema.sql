-- Medicare Plus Hospital - Database Schema
-- Run this once in phpMyAdmin (or `mysql -u root -p < schema.sql`)

CREATE DATABASE IF NOT EXISTS medicare_plus
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE medicare_plus;

-- 1) Patients
CREATE TABLE IF NOT EXISTS patients (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(100) NOT NULL,
    age     INT          NOT NULL,
    gender  VARCHAR(10),
    contact VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2) Doctors
CREATE TABLE IF NOT EXISTS doctors (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(100) NOT NULL,
    specialization VARCHAR(100),
    contact        VARCHAR(20),
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3) Appointments
CREATE TABLE IF NOT EXISTS appointments (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    patient_id       INT NOT NULL,
    doctor_id        INT NOT NULL,
    appointment_date DATE NOT NULL,
    notes            VARCHAR(255),
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id)  REFERENCES doctors(id)  ON DELETE CASCADE
);

-- Sample seed data (optional)
INSERT INTO doctors (name, specialization, contact) VALUES
    ('Dr. Sarah Johnson', 'Cardiology',  '+61 2 5550 1001'),
    ('Dr. Michael Lee',   'Pediatrics',  '+61 2 5550 1002'),
    ('Dr. Anita Sharma',  'Neurology',   '+61 2 5550 1003');
