-- --------------------------------------------------------
-- Run this in phpMyAdmin on your "useraccounts" database
-- --------------------------------------------------------

-- Table to store quiz results
CREATE TABLE IF NOT EXISTS `quiz_results` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL DEFAULT 'Web Development',
  `score` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `attempt_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for admin account (only one admin)
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin account
-- Username: admin
-- Password: admin123  (SHA1 hashed)
INSERT INTO `admin` (`username`, `password`) VALUES
('admin', '0a54e04ba6af03b8ebaab4b4e94fbeb5b4c44b57');

-- Add UNIQUE on email if not already done
ALTER IGNORE TABLE `users` ADD UNIQUE KEY `email` (`email`);