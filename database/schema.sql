-- JEWJ Technical Consultants Limited - MySQL Database Schema
-- Compatible with MySQL 5.7+ / MariaDB 10.4+ (XAMPP)

CREATE DATABASE IF NOT EXISTS `jewj_consultants`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `jewj_consultants`;

-- 1. Admin Users
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `role` VARCHAR(60) NOT NULL DEFAULT 'Administrator',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Company Updates & News
CREATE TABLE IF NOT EXISTS `updates` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `category` ENUM('News', 'Project Update', 'Training', 'Announcement') NOT NULL DEFAULT 'News',
  `summary` VARCHAR(400) NOT NULL,
  `content` TEXT NOT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Photo Gallery
CREATE TABLE IF NOT EXISTS `photos` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(160) NOT NULL,
  `category` ENUM(
    'Milk Collection Centres',
    'Small & Medium Plants',
    'Large-Scale Plants',
    'Training Clinics',
    'Equipment'
  ) NOT NULL DEFAULT 'Training Clinics',
  `caption` VARCHAR(350) DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Events
CREATE TABLE IF NOT EXISTS `events` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `event_type` ENUM(
    'Training Clinic',
    'Factory Commissioning',
    'B2B Showcase',
    'Field Visit',
    'Graduation'
  ) NOT NULL DEFAULT 'Training Clinic',
  `event_date` DATE NOT NULL,
  `end_date` DATE DEFAULT NULL,
  `event_time` VARCHAR(80) NOT NULL DEFAULT '08:30 AM - 04:30 PM',
  `location` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `capacity` INT UNSIGNED NOT NULL DEFAULT 50,
  `status` ENUM('upcoming', 'ongoing', 'completed', 'cancelled') NOT NULL DEFAULT 'upcoming',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Event Registrations / RSVPs
CREATE TABLE IF NOT EXISTS `event_registrations` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `event_id` INT UNSIGNED NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `organization` VARCHAR(150) DEFAULT NULL,
  `notes` VARCHAR(400) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_event_reg_event`
    FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Recruiter & Training Program Schedules
CREATE TABLE IF NOT EXISTS `program_schedules` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `cohort_title` VARCHAR(200) NOT NULL,
  `program_type` ENUM(
    'Recruiter Program',
    '7-Day Dairy Training',
    'GMP & HACCP Audit',
    'DIMS Workshop'
  ) NOT NULL DEFAULT 'Recruiter Program',
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `location` VARCHAR(200) NOT NULL,
  `target_audience` VARCHAR(255) NOT NULL,
  `trainer_name` VARCHAR(120) NOT NULL,
  `fee_tsh` VARCHAR(80) DEFAULT 'Contact for Quote',
  `slots_available` INT UNSIGNED NOT NULL DEFAULT 30,
  `status` ENUM('open', 'closed', 'completed') NOT NULL DEFAULT 'open',
  `description` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 7. Recruiter / Program Applications
CREATE TABLE IF NOT EXISTS `program_applications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `schedule_id` INT UNSIGNED NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `organization` VARCHAR(150) DEFAULT NULL,
  `role_applied` VARCHAR(120) DEFAULT NULL,
  `experience_level` ENUM('Beginner / Artisan', 'Intermediate Processor', 'Plant Supervisor / Manager', 'Graduate / Trainee') NOT NULL DEFAULT 'Beginner / Artisan',
  `notes` VARCHAR(400) DEFAULT NULL,
  `status` ENUM('pending', 'reviewed', 'accepted', 'declined') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_prog_app_schedule`
    FOREIGN KEY (`schedule_id`) REFERENCES `program_schedules`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 8. Contact Inquiries
CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) DEFAULT NULL,
  `subject` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Initial Admin is seeded on first visit to /admin/login.php when ADMIN_SEED_PASSWORD (>=12 chars) is set in environment variables.

-- Seed Initial Updates
INSERT INTO `updates` (`title`, `category`, `summary`, `content`, `is_published`) VALUES
(
  'CHAWAKIM Cooperative Dairy Capacity Expansion Completed',
  'Project Update',
  'JEWJ Technical Consultants supplied and commissioned a 1,000 L/hr homogeniser, 5,000L cooling tank, and automatic cup filling machine at Kiluvya, Kisarawe.',
  'Our engineering team successfully completed the expansion of CHAWAKIM Cooperative Dairy in Kiluvya, Kisarawe, Pwani. The installation included a 1,000 litres/hour homogeniser, a 5,000-litre milk-cooling and storage tank, a 1,000 L/hr plate pasteuriser, a 1,000L semi-automatic CIP unit, an automatic cup filling and sealing machine (1,200 cups/hr), and an air compressor with refrigerated air drier.',
  1
),
(
  '7-Day Dairy Processing Clinic: Yogurt, Mtindi & Soft Cheese',
  'Training',
  'Registration is now open for cooperatives, youth groups, women entrepreneurs, and plant operators across Tanzania.',
  'Using our participatory Do-and-Learn methodology, JEWJ is hosting intensive 7-day practical clinics covering milk quality testing (alcohol & lactometer), yogurt & mtindi fermentation, soft cheese production, CIP/COP plant sanitation, DIMS record-keeping, and B2B go-to-market strategies.',
  1
),
(
  'Regional Expansion: Dairy Plant Installations in Rwanda & Burundi',
  'News',
  'JEWJ continues East African technical consultancy with 1,000 L/hr plants in Musanze & Kigali (Rwanda) and Kiryama (Burundi).',
  'Working alongside regional partners such as ANTE Tanzania, JEWJ Technical Consultants Limited has commissioned 1,000 L/hr dairy plants for Alpha Dairy (Musanze) and Masaka Creameries (Kigali), as well as cheese vat and cold-room condensing unit installations in Kiryama, Burundi.',
  1
);

-- Seed Initial Events
INSERT INTO `events` (`title`, `event_type`, `event_date`, `end_date`, `event_time`, `location`, `description`, `capacity`, `status`) VALUES
(
  'Dairy Processing & Value Addition Clinic (Dar es Salaam)',
  'Training Clinic',
  DATE_ADD(CURDATE(), INTERVAL 14 DAY),
  DATE_ADD(CURDATE(), INTERVAL 20 DAY),
  '08:30 AM - 04:30 PM',
  'JEWJ Training Centre & Partner Plant, Dar es Salaam',
  'Hands-on 7-day clinic covering raw milk screening, yogurt, mtindi, and soft cheese production, DIMS record keeping, and GMP/HACCP compliance.',
  40,
  'upcoming'
),
(
  'East Africa Dairy Equipment & Commissioning Showcase',
  'B2B Showcase',
  DATE_ADD(CURDATE(), INTERVAL 30 DAY),
  DATE_ADD(CURDATE(), INTERVAL 31 DAY),
  '09:00 AM - 05:00 PM',
  'Mwalimu House Conference Hall, Uhuru Road, Dar es Salaam',
  'Live demonstration of milk pasteurizers, cooling tanks, CIP units, and packaging machinery for dairy cooperatives and commercial investors.',
  80,
  'upcoming'
),
(
  'Faraja Drinking Water 4,000 L/hr Plant Commissioning',
  'Factory Commissioning',
  DATE_SUB(CURDATE(), INTERVAL 45 DAY),
  DATE_SUB(CURDATE(), INTERVAL 45 DAY),
  '10:00 AM - 03:00 PM',
  'Visiga Madafu, Pwani',
  'Official commissioning and operator handover for Manow Company (Faraja drinking water) 4,000-litre-per-hour bottling facility.',
  35,
  'completed'
);

-- Seed Initial Recruiter & Training Program Schedules
INSERT INTO `program_schedules` (`cohort_title`, `program_type`, `start_date`, `end_date`, `location`, `target_audience`, `trainer_name`, `fee_tsh`, `slots_available`, `status`, `description`) VALUES
(
  'Cohort Q1: Dairy Plant Operators & Quality Recruiter Program',
  'Recruiter Program',
  DATE_ADD(CURDATE(), INTERVAL 10 DAY),
  DATE_ADD(CURDATE(), INTERVAL 24 DAY),
  'Dar es Salaam & Morogoro Partner Plants',
  'Dairy graduates, cooperative technicians, plant machine operators, and QA trainees',
  'Mr. Joash Kiyoya & Mr. Bula',
  'Sponsored / Registration Fee TZS 150,000',
  25,
  'open',
  'A structured recruitment and technical readiness program preparing candidates for placement in partner dairy processing plants across Tanzania. Includes practical assessment on pasteurizers, homogenizers, CIP systems, and HACCP compliance.'
),
(
  'Seven-Day Dairy Processing Training (Yogurt, Mtindi & Cheese)',
  '7-Day Dairy Training',
  DATE_ADD(CURDATE(), INTERVAL 18 DAY),
  DATE_ADD(CURDATE(), INTERVAL 24 DAY),
  'Mwanza & Lake Zone Training Hub',
  'Local artisans, youth groups, women groups, cooperative members, and SMEs',
  'Mr. Ladislaus & Mr. William',
  'TZS 250,000 per participant',
  30,
  'open',
  'Full 7-day practical curriculum delivered in Swahili and English: milking hygiene, alcohol & lactometer testing, yogurt & mtindi fermentation, soft cheese making, DIMS record-keeping, packaging, B2B sales simulation, and certification.'
),
(
  'DIMS Record-Keeping & HACCP Compliance Workshop',
  'DIMS Workshop',
  DATE_ADD(CURDATE(), INTERVAL 35 DAY),
  DATE_ADD(CURDATE(), INTERVAL 37 DAY),
  'Dar es Salaam (Mwalimu House, Uhuru Road)',
  'Plant managers, cooperative accountants, and quality assurance auditors',
  'Mr. William & Mr. Abrahman',
  'TZS 180,000 per participant',
  20,
  'open',
  'Focused workshop on implementing Dairy Information Management Systems (DIMS), batch traceability, GMP/HACCP audit readiness, and effluent disposal compliance.'
);
