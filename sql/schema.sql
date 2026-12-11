-- Database Export for Dr. Keroni Frederick Medical Clinic CRUD Application
-- Compatible with XAMPP (MariaDB/MySQL) and Cloud MySQL (Aiven / AWS RDS)

CREATE DATABASE IF NOT EXISTS `keroni_clinic_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `keroni_clinic_db`;

DROP TABLE IF EXISTS `appointments`;

CREATE TABLE `appointments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_name` VARCHAR(120) NOT NULL,
  `patient_age` TINYINT UNSIGNED NOT NULL,
  `patient_phone` VARCHAR(30) NOT NULL,
  `visit_reason` VARCHAR(255) NOT NULL,
  `appointment_date` DATE NOT NULL,
  `appointment_time` TIME NOT NULL,
  `status` ENUM('Scheduled', 'In Consultation', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Scheduled',
  `doctor_notes` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `appointments` (`patient_name`, `patient_age`, `patient_phone`, `visit_reason`, `appointment_date`, `appointment_time`, `status`, `doctor_notes`) VALUES
('Marcus Baptiste', 34, '+1 (473) 415-0192', 'Annual Wellness & Blood Pressure Check', CURDATE(), '09:30:00', 'Completed', 'BP 118/76 mmHg. Routine labs ordered.'),
('Aria St. Louis', 27, '+1 (473) 420-8834', 'Persistent Migraine & Fatigue Evaluation', CURDATE(), '11:00:00', 'In Consultation', 'Reviewing hydration, sleep hygiene, and vision.'),
('Devon Charles', 52, '+1 (473) 409-3310', 'Follow-up Diabetes Management', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:15:00', 'Scheduled', 'Bring fasting glucose log from past 2 weeks.'),
('Camille Redhead', 41, '+1 (473) 456-7721', 'Seasonal Allergy & Sinus Congestion', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', 'Scheduled', 'Prescribe non-drowsy antihistamine if needed.');
