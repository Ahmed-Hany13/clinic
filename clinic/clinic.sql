CREATE DATABASE IF NOT EXISTS clinic;
USE clinic;


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL ,
    password VARCHAR(255) NOT NULL,
    phone int NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    role VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS contacts(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_name VARCHAR(255) NOT NULL,
    user_email VARCHAR(255) NOT NULL,
    user_phone int NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message text NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);


