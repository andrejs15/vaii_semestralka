CREATE TABLE property_types
(
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) NULL
);

INSERT INTO property_types (name, description)
VALUES ('House', 'Rodinné domy a samostatne stojace domy'),
       ('Apartment', 'Byty a apartmány'),
       ('Villa', 'Vily a nadštandardné rodinné domy'),
       ('Cabin', 'Chaty a rekreačné nehnuteľnosti');

INSERT IGNORE INTO property_types (name, description)
SELECT DISTINCT propertyType, NULL
FROM properties
WHERE propertyType IS NOT NULL
  AND propertyType <> '';

ALTER TABLE properties
    ADD COLUMN propertyTypeId INT NULL AFTER size;

UPDATE properties p
    JOIN property_types pt ON pt.name = p.propertyType
SET p.propertyTypeId = pt.id;

ALTER TABLE properties
    ADD CONSTRAINT fk_properties_property_type
        FOREIGN KEY (propertyTypeId)
            REFERENCES property_types (id)
            ON UPDATE CASCADE
            ON DELETE SET NULL;

ALTER TABLE properties
    DROP COLUMN propertyType;
