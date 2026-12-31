CREATE DATABASE IF NOT EXISTS gadgethub
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gadgethub;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(50)  NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    phone      VARCHAR(11)  NOT NULL,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('customer', 'salesman', 'manager') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, phone, password, role) VALUES
('Demo Manager', 'manager@gadgethub.com', '01700000000',
 '$2y$10$JW/kDmHLpbY9Nq1E40jlculZBCLzj9A1VZu77UYFVfoZ.3dBICqJa', 'manager');