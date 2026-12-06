ALTER TABLE users
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

UPDATE users
SET role = 'admin'
WHERE username = 'admin';

INSERT IGNORE INTO users (username, passwordHash, name, role)
VALUES (
    'testuser',
    '$2y$12$kB7TTImGGxYP2Uy0IyPm8.5Lr2fuWsWIIGSlrQ7pzcRuS9IBvsmfy',
    'Test User',
    'user'
);

ALTER TABLE properties
    ADD COLUMN userId INT NULL AFTER id;

UPDATE properties
SET userId = (
    SELECT id
    FROM users
    WHERE username = 'admin'
    LIMIT 1
)
WHERE userId IS NULL;

ALTER TABLE properties
    MODIFY COLUMN userId INT NOT NULL;

ALTER TABLE properties
    ADD CONSTRAINT fk_properties_user
        FOREIGN KEY (userId)
            REFERENCES users (id)
            ON UPDATE CASCADE
            ON DELETE RESTRICT;
