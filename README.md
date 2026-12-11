# Dr. Keroni Frederick Medical Clinic — PHP & MySQL CRUD Application

A full-stack PHP 8 + MySQL (PDO) patient appointment management system built for **Dr. Keroni Frederick**, designed for local development with **XAMPP** and **VS Code**, and cloud deployment on **Render** with an online MySQL database (e.g., **Aiven**).

## Project Structure
```text
keroni-frederick-clinic-crud/
├── config/
│   └── db.php                  # Environment-aware PDO MySQL connection
├── public/
│   ├── assets/
│   │   ├── css/style.css       # Responsive clinical UI theme
│   │   └── images/
│   │       └── dr-keroni.svg   # Replace with dr-keroni.jpg or dr-keroni.png
│   ├── index.php               # READ: Dashboard, stats, search/filter & patient list
│   ├── create.php              # CREATE: Schedule new patient appointment
│   ├── edit.php                # UPDATE: Edit patient details, status & clinical notes
│   └── delete.php              # DELETE: Secure POST deletion of records
├── sql/
│   └── schema.sql              # Exported MySQL database schema and seed data
├── Dockerfile                  # Production Apache + PHP 8.3 container for Render
└── README.md
```

## Adding Dr. Keroni Frederick's Photo
Drop your photo into `public/assets/images/` named `dr-keroni.jpg` (or `.png` / `.webp`). `public/index.php` automatically detects and displays it!

## Local Setup (XAMPP + VS Code)
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` and import `sql/schema.sql`.
3. Place this folder inside `C:\xampp\htdocs\keroni-frederick-clinic-crud` (or `/Applications/XAMPP/htdocs/...` on macOS).
4. Visit `http://localhost/keroni-frederick-clinic-crud/public/`.
