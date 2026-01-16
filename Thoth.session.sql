CREATE TABLE IF NOT EXISTS students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name varchar(50) NOT NULL,
    email varchar (100) UNIQUE NOT NULL,
    password varchar(30) NOT NULL
);
CREATE TABLE IF NOT EXISTS courses (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    title varchar(250) NOT NULL,
    description TEXT
);
CREATE TABLE IF NOT EXISTS enrollments (
    enrollments_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
    ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(course_id)
    ON DELETE CASCADE
);
