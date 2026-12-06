CREATE TABLE users
(
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(255) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NOT NULL,
    name         VARCHAR(255) NOT NULL
);

INSERT INTO users (username, passwordHash, name)
VALUES (
           'admin',
           '$2y$12$hv00Pooj80S0NU1eS.R1kuYzRLj8NhfJxlSzdxxVNvd85UUrVI39i',
           'Admin'
       );