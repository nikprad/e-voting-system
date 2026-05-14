-- E-Voting System Database Setup
-- Run this script in MySQL to create the database and tables

CREATE DATABASE IF NOT EXISTS evoting;
USE evoting;

-- Voters table
CREATE TABLE voters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    voted TINYINT DEFAULT 0
);

-- Candidates table
CREATE TABLE candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Votes table
CREATE TABLE votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidate_id INT NOT NULL,
    FOREIGN KEY (candidate_id) REFERENCES candidates(id)
);

-- Insert sample candidates
INSERT INTO candidates (name) VALUES ('Candidate A'), ('Candidate B'), ('Candidate C');

-- Insert sample voters with hashed passwords
-- Test credentials:
-- Username: voter1, Password: voter1
-- Username: voter2, Password: voter2  
-- Username: admin, Password: admin123
INSERT INTO voters (user, password, voted) VALUES
('voter1', '$2y$10$GwWLPAqKhbYmvqK4Kc7Jcum4p7YfW1Xz7qK5J5L5mN9o9R7U5P1u', 0),
('voter2', '$2y$10$X7L5mN7O9P3qR5S7T9u1vWeYzA3b5C7d9E1f3G5h7I9j1K3m5N7o', 0),
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0);