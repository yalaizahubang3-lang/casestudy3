CREATE DATABASE IF NOT EXISTS club_member_db;
USE club_member_db;

CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    interest_group VARCHAR(100) NOT NULL,
    membership_level INT NOT NULL
);

INSERT INTO members
(member_number, full_name, email, interest_group, membership_level)
VALUES
('MEM-001', 'Dakota Flores', 'dakota@example.com', 'Photography', 1),
('MEM-002', 'Morgan Reyes', 'morgan@example.com', 'Hiking', 2),
('MEM-003', 'Taylor Santos', 'taylor@example.com', 'Book Club', 3);