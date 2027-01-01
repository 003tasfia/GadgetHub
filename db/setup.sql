CREATE DATABASE IF NOT EXISTS gadgethub
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gadgethub;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(50)  NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    phone      VARCHAR(11)  NOT NULL,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('customer', 'admin', 'manager') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS products (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    category_id     INT NOT NULL,
    name            VARCHAR(100)  NOT NULL UNIQUE,
    description     TEXT          NOT NULL,
    brand           VARCHAR(50)   NOT NULL,
    price           INT NOT NULL,
    stock           INT NOT NULL DEFAULT 0,
    warranty_months INT NOT NULL DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@gadgethub.com', '01756478965',
 '$2y$10$9lhfWMjYvnp7H7u7vP7.xuwL.ab80ZJ2z1HI638l3hOWMuh3/17XC', 'admin');

INSERT INTO users (name, email, phone, password, role) VALUES
('Demo Manager', 'manager@gadgethub.com', '01700000000',
 '$2y$10$JW/kDmHLpbY9Nq1E40jlculZBCLzj9A1VZu77UYFVfoZ.3dBICqJa', 'manager');