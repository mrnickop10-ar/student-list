CREATE DATABASE school_db;
USE school_db;
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(100)
);
INSERT INTO students (name, email, course) VALUES
('Ram Sharma', 'ram@gmail.com', 'BSc CSIT'),
('Sita Thapa', 'sita@gmail.com', 'BCA'),
('Hari KC', 'hari@gmail.com', 'BIT'),
('Gita Rai', 'gita@gmail.com', 'BIM'),
('Nabin Joshi', 'nabin@gmail.com', 'BSc CSIT');
