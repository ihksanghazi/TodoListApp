-- ================================
-- DATABASE
-- ================================
CREATE DATABASE IF NOT EXISTS db_php_todo;
USE db_php_todo;

-- ================================
-- TABLE: users
-- ================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- TABLE: todolists
-- ================================
CREATE TABLE todolists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    is_done BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_user_todo
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);
