-- Baptism Registration Database
-- Default admin user: admin / admin123

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100),
  `role` ENUM('admin', 'staff', 'member') DEFAULT 'staff',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `baptism_members` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100),
  `phone` VARCHAR(20),
  `date_of_birth` DATE,
  `address` TEXT,
  `registration_date` DATE NOT NULL,
  `status` ENUM('registered', 'confirmed', 'completed', 'cancelled') DEFAULT 'registered',
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `baptism_cards` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `card_number` VARCHAR(50) UNIQUE NOT NULL,
  `member_id` INT NOT NULL,
  `issue_date` DATE NOT NULL,
  `baptism_date` DATE,
  `status` ENUM('pending', 'active', 'used', 'archived') DEFAULT 'pending',
  `printed` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`member_id`) REFERENCES `baptism_members`(`id`)
);

CREATE TABLE `activity_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user` VARCHAR(100),
  `action` VARCHAR(100),
  `description` TEXT,
  `date` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`username`, `password`, `email`, `role`) 
VALUES ('admin', '0192023a7bbd73250516f069df18b500', 'admin@church.org', 'admin');
