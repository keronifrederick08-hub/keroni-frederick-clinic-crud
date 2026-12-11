# Dr. Keroni Frederick Medical Practice — Patient & Appointment CRUD Application

A full-stack **PHP 8 and MySQL (PDO) CRUD web application** created for **Dr. Keroni Frederick's Medical Practice**. The application provides a clean clinical dashboard to schedule patient appointments, view live practice statistics, search and filter patient visits, update consultation statuses and clinical notes, and delete cancelled or outdated records.

## Overview of Features

- **Doctor Profile & Live Practice Metrics (`public/index.php`):** Displays Dr. Keroni Frederick's physician header, portrait (`dr-keroni.jpg` / `.jpeg` with `dr-keroni.svg` fallback), and real-time counters for Total Records, Scheduled Visits, In Consultation, and Completed Appointments.
- **Create Patient Appointments (`public/create.php`):** Adds new patient records—including patient name, age, phone number, reason for visit, appointment date, appointment time, visit status (`Scheduled`, `In Consultation`, `Completed`, or `Cancelled`), and optional clinical notes—using server-side validation and prepared SQL inserts.
- **Read, Search & Filter Records (`public/index.php`):** Displays all patient appointments sorted chronologically, with keyword search across patient names, phone numbers, and visit reasons, plus filtering by visit status.
- **Update Records (`public/edit.php`):** Loads an existing appointment by ID so patient details, dates, times, visit statuses, and doctor's notes can be edited and saved.
- **Delete Records (`public/delete.php`):** Removes selected patient records safely through a `POST` request with user confirmation.

## Project Structure

```text
keroni-frederick-clinic-crud/
├── config/
│   └── db.php                    # PDO MySQL database connection (XAMPP & Render compatible)
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css         # Responsive clinic dashboard styling
│   │   └── images/
│   │       ├── dr-keroni.jpg     # Physician profile photo
│   │       └── dr-keroni.svg     # Fallback physician avatar
│   ├── index.php                 # Read records, search/filter, and summary metrics
│   ├── create.php                # Create new patient appointment
│   ├── edit.php                  # Update existing patient appointment
│   └── delete.php                # Delete patient appointment
├── sql/
│   └── schema.sql                # Exported MySQL database schema and sample data
├── .gitignore                    # Ignores local environment and OS/IDE files
├── Dockerfile                    # PHP 8.3 + Apache container configuration for Render
└── README.md                     # Project documentation