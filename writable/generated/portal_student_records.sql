CREATE TABLE portal_student_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(120) UNIQUE,
    enrolled_on DATE NOT NULL,
    is_active TINYINT(1)
);
