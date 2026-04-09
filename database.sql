
USE symposium;

-- USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role VARCHAR(20) DEFAULT 'student'
);

-- PAPERS
CREATE TABLE papers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(200),
    file VARCHAR(200),
    status VARCHAR(20) DEFAULT 'Pending',
    session_time VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(id)
);