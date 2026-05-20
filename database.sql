CREATE DATABASE student_marks_db;
USE student_marks_db;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

INSERT INTO admins (username, password) VALUES ('admin', '1234');

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    department VARCHAR(100)
);

CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject1 INT DEFAULT 0,
    subject2 INT DEFAULT 0,
    subject3 INT DEFAULT 0,
    subject4 INT DEFAULT 0,
    subject5 INT DEFAULT 0,
    total INT DEFAULT 0,
    percentage DECIMAL(5,2),
    grade VARCHAR(10),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);