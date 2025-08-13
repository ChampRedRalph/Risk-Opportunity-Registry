-- Create database and tables
CREATE DATABASE IF NOT EXISTS risk_registry_mock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE risk_registry_mock;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, full_name) VALUES
('manager', 'manager123', 'Registry Manager');

DROP TABLE IF EXISTS registry;
CREATE TABLE registry (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('Risk','Opportunity') NOT NULL DEFAULT 'Risk',
  title VARCHAR(255) NOT NULL,
  owner VARCHAR(100) DEFAULT '',
  status VARCHAR(30) NOT NULL DEFAULT 'Open',
  impact TINYINT NOT NULL DEFAULT 3,
  likelihood TINYINT NOT NULL DEFAULT 3,
  mitigation TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample entries
INSERT INTO registry (type, title, owner, status, impact, likelihood, mitigation) VALUES
('Risk', 'Data Loss due to Inadequate Backups', 'ICT', 'Monitoring', 5, 2, 'Implement weekly full and daily incremental backups; test restores monthly.'),
('Risk', 'Downtime during System Upgrade', 'ICT', 'Open', 4, 3, 'Schedule maintenance window; rollback plan ready; notify users.'),
('Opportunity', 'Automate Manual Report Generation', 'Planning', 'Open', 3, 4, 'Prototype a reporting script to reduce prep time by 60%.'),
('Risk', 'Unauthorized Access Attempts', 'Security', 'Mitigated', 4, 2, 'Enforce strong passwords and 2FA; review logs weekly.');
