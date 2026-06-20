SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Admin table
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin` (`username`, `password`, `full_name`) VALUES
('admin@gmail.com', 'admin123', 'System Administrator');

-- Residents table
CREATE TABLE `residents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `proof_image` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_approved` TINYINT(1) DEFAULT 0,
  `is_rejected` TINYINT(1) DEFAULT 0,
  `is_pending` TINYINT(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Document Requests table
CREATE TABLE `document_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `resident_id` int(11) NOT NULL,
  `tracking_number` varchar(20) NOT NULL,
  `document_type` enum(
    'Barangay Clearance',
    'Certificate of Residency',
    'Indigency'
  ) NOT NULL,
  `purpose` text NOT NULL,
  `full_name_request` varchar(100) DEFAULT NULL,
  `sitio` varchar(100) DEFAULT NULL,
  `age` varchar(5) DEFAULT NULL,
  `civil_status` varchar(20) DEFAULT NULL,
  `years_of_residency` varchar(10) DEFAULT NULL,
  `extra_info` text DEFAULT NULL,
  `status` enum(
    'Pending',
    'Processing',
    'Ready to Pick Up',
    'Completed',
    'Rejected'
  ) DEFAULT 'Pending',
  `price` DECIMAL(10,2) DEFAULT 0.00,
  `payment_status` VARCHAR(20) DEFAULT 'Unpaid',
  `amount_paid` DECIMAL(10,2) DEFAULT 0.00,
  `request_date` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tracking_number` (`tracking_number`),
  FOREIGN KEY (`resident_id`) REFERENCES `residents`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notifications table
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `resident_id` int(11) DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `ref_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`resident_id`) REFERENCES `residents`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;