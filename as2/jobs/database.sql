-- ============================================================
-- database.sql
-- Jo's Jobs — CSY2089 Web Programming Assignment 2
--
-- Additive on top of the original `job`, `category`, `applicants`
-- tables (unchanged structurally) and introduces the new tables
-- required to implement Jo's requested features:
--
--   staff_users  -> replaces the single shared admin password (#7)
--   clients      -> client portal accounts (#8)
--   enquiries    -> contact form submissions + staff workflow (#10)
--
-- Also adds isArchived/archivedAt/clientId/createdAt to `job` for
-- archiving (#4), client ownership (#8.3), and date-received
-- tracking + sorting (#5). Safe to import fresh OR on top of the
-- original import.sql dump.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `job` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `job`;

-- ============================================================
-- category (unchanged structure)
-- ============================================================
CREATE TABLE IF NOT EXISTS `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `category` (`id`, `name`) VALUES
(1, 'IT'),
(2, 'Human Resources'),
(4, 'Sales');

-- ============================================================
-- job — extended with archiving + client ownership + createdAt
-- ============================================================
CREATE TABLE IF NOT EXISTS `job` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longblob,
  `salary` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `closingDate` date DEFAULT NULL,
  `categoryId` int(11) DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `job` ADD COLUMN IF NOT EXISTS `isArchived` TINYINT(1) NOT NULL DEFAULT 0 AFTER `location`;
ALTER TABLE `job` ADD COLUMN IF NOT EXISTS `archivedAt` DATETIME NULL DEFAULT NULL AFTER `isArchived`;
ALTER TABLE `job` ADD COLUMN IF NOT EXISTS `clientId` INT(11) NULL DEFAULT NULL AFTER `archivedAt`;
ALTER TABLE `job` ADD COLUMN IF NOT EXISTS `createdAt` DATETIME NULL DEFAULT CURRENT_TIMESTAMP AFTER `clientId`;

ALTER TABLE `job` ADD INDEX IF NOT EXISTS `idx_job_category` (`categoryId`);
ALTER TABLE `job` ADD INDEX IF NOT EXISTS `idx_job_archived` (`isArchived`);
ALTER TABLE `job` ADD INDEX IF NOT EXISTS `idx_job_closing`  (`closingDate`);
ALTER TABLE `job` ADD INDEX IF NOT EXISTS `idx_job_client`   (`clientId`);

-- Sample job data (only inserted if the row id doesn't already exist,
-- so this never duplicates rows on top of the original import.sql)
INSERT INTO `job` (`id`, `title`, `description`, `salary`, `closingDate`, `categoryId`, `location`, `isArchived`, `createdAt`)
SELECT * FROM (SELECT
    3, 'First level tech support',
    'Job overview: To work alongside the IT field based team in one of our acute Hospital sites.',
    '£15,000 - £18,000', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 1, 'Northampton', 0, NOW()
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `job` WHERE `id` = 3);

INSERT INTO `job` (`id`, `title`, `description`, `salary`, `closingDate`, `categoryId`, `location`, `isArchived`, `createdAt`)
SELECT * FROM (SELECT
    4, 'IT Infrastructure Manager',
    'As an experienced IT Infrastructure Manager, you will work closely with the Head of IT.',
    '£45,000 - £58,000', DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1, 'Northampton', 0, NOW()
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `job` WHERE `id` = 4);

INSERT INTO `job` (`id`, `title`, `description`, `salary`, `closingDate`, `categoryId`, `location`, `isArchived`, `createdAt`)
SELECT * FROM (SELECT
    5, 'Sales Assistant',
    'Our client is an award winning sales and marketing organisation looking to enhance their team.',
    '£12,000 - £15,000', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 4, 'Northampton', 0, NOW()
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `job` WHERE `id` = 5);

INSERT INTO `job` (`id`, `title`, `description`, `salary`, `closingDate`, `categoryId`, `location`, `isArchived`, `createdAt`)
SELECT * FROM (SELECT
    6, 'HR Manager',
    'An ambitious HR Manager is required to help deliver an effective Human Resource service.',
    '£35,000 - £40,000', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 2, 'Northampton', 0, NOW()
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `job` WHERE `id` = 6);

-- ============================================================
-- applicants (unchanged structure)
-- ============================================================
CREATE TABLE IF NOT EXISTS `applicants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` longblob,
  `jobId` int(11) DEFAULT NULL,
  `cv` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `applicants` ADD INDEX IF NOT EXISTS `idx_applicants_job` (`jobId`);

-- ============================================================
-- staff_users (Jo's requirement #7)
-- ============================================================
CREATE TABLE IF NOT EXISTS `staff_users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` ENUM('admin','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_staff_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account: username "admin", password "Admin@1234"
-- (change this immediately after first login via Staff Accounts)
INSERT IGNORE INTO `staff_users` (`id`, `username`, `password_hash`, `full_name`, `role`) VALUES
(1, 'admin', '$2y$12$YKkMWf5k5J3V2e7rlSxLPO9z7vVILLNCAqG4I5XhEdFgQNzH5LK2K', 'Site Administrator', 'admin');

-- ============================================================
-- clients (Jo's requirement #8)
-- ============================================================
CREATE TABLE IF NOT EXISTS `clients` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `company_name` VARCHAR(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_name` VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` VARCHAR(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` VARCHAR(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_client_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @fk_exists := (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'job' AND CONSTRAINT_NAME = 'fk_job_client'
);
SET @sql := IF(@fk_exists = 0,
    'ALTER TABLE `job` ADD CONSTRAINT `fk_job_client` FOREIGN KEY (`clientId`) REFERENCES `clients`(`id`) ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @fk_exists2 := (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'job' AND CONSTRAINT_NAME = 'fk_job_category'
);
SET @sql2 := IF(@fk_exists2 = 0,
    'ALTER TABLE `job` ADD CONSTRAINT `fk_job_category` FOREIGN KEY (`categoryId`) REFERENCES `category`(`id`)',
    'SELECT 1'
);
PREPARE stmt2 FROM @sql2; EXECUTE stmt2; DEALLOCATE PREPARE stmt2;

SET @fk_exists3 := (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'applicants' AND CONSTRAINT_NAME = 'fk_applicants_job'
);
SET @sql3 := IF(@fk_exists3 = 0,
    'ALTER TABLE `applicants` ADD CONSTRAINT `fk_applicants_job` FOREIGN KEY (`jobId`) REFERENCES `job`(`id`) ON DELETE CASCADE',
    'SELECT 1'
);
PREPARE stmt3 FROM @sql3; EXECUTE stmt3; DEALLOCATE PREPARE stmt3;

-- ============================================================
-- enquiries (Jo's requirement #10)
-- ============================================================
CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `surname` VARCHAR(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` VARCHAR(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` VARCHAR(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enquiry_text` TEXT COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` ENUM('new','open','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `assigned_to` INT(11) DEFAULT NULL,
  `completed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_enquiries_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @fk_exists4 := (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'enquiries' AND CONSTRAINT_NAME = 'fk_enquiry_staff'
);
SET @sql4 := IF(@fk_exists4 = 0,
    'ALTER TABLE `enquiries` ADD CONSTRAINT `fk_enquiry_staff` FOREIGN KEY (`assigned_to`) REFERENCES `staff_users`(`id`) ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE stmt4 FROM @sql4; EXECUTE stmt4; DEALLOCATE PREPARE stmt4;
