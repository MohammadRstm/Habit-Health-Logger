<?php
require_once __DIR__ . "/../database/db_connection.php";

try {
    $users_roles_table = "
    CREATE TABLE roles(
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(100) NOT NULL
    );";
    if (!$conn->query($users_roles_table)) {
        throw new Exception($conn->error);
    }

    $user_roles_data = "
    INSERT INTO roles(title) VALUES ('admin'), ('user');";
    if (!$conn->query($user_roles_data)) {
        throw new Exception($conn->error);
    }

    $users_table = "
    CREATE TABLE users(
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        role_id INT(11) NOT NULL,
        first_name VARCHAR(255) NOT NULL,
        last_name VARCHAR(255) NOT NULL,
        birth_date DATE NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password TEXT NOT NULL,
        FOREIGN KEY (role_id) REFERENCES roles(id)
    );";
    if (!$conn->query($users_table)) {
        throw new Exception($conn->error);
    }

    $entries_table = "
    CREATE TABLE entries(
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        raw_text TEXT NOT NULL,
        json_response JSON NOT NULL,
        entry_date DATE NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
    );";
    if (!$conn->query($entries_table)) {
        throw new Exception($conn->error);
    }

    echo "Migration 001 completed successfully!";

} catch (Exception $err) {
    die('MIGRATION 001 FAILED | ' . $err->getMessage());
}
