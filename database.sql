CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    major VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, major, phone) VALUES
('Ahmed Zeyad Khalil Harb Abu Hilal', 'ah2004ze@gmail.com', 'Computer Engineering and Artificial Intelligence', '0592962575'),
('Omar Hassan', 'omar@example.com', 'Web Development', '0591112233'),
('Sara Ali', 'sara@example.com', 'Information Technology', '0594445566'),
('Mohammed Khaled', 'mohammed@example.com', 'Computer Science', '0597778899'),
('Mona Saleh', 'mona@example.com', 'Software Engineering', '0593332211');
