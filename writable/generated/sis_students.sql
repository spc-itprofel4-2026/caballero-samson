CREATE TABLE sis_students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(255),
    enrolled_on DATE NOT NULL,
    is_active TINYINT(1)
);
