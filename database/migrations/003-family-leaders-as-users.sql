ALTER TABLE families
    ADD COLUMN father_user_id INT UNSIGNED NULL,
    ADD COLUMN mother_user_id INT UNSIGNED NULL;

UPDATE families f
SET father_user_id = (
        SELECT u.id
        FROM users u
        WHERE u.family_id = f.id AND u.role = 'leader' AND u.gender = 'male'
        ORDER BY u.id
        LIMIT 1
    ),
    mother_user_id = (
        SELECT u.id
        FROM users u
        WHERE u.family_id = f.id AND u.role = 'leader' AND u.gender = 'female'
        ORDER BY u.id
        LIMIT 1
    );

UPDATE users SET family_id = NULL WHERE role = 'leader';

ALTER TABLE families
    DROP COLUMN father_name,
    DROP COLUMN father_photo,
    DROP COLUMN mother_name,
    DROP COLUMN mother_photo;

ALTER TABLE families
    ADD CONSTRAINT families_father_user_fk
        FOREIGN KEY (father_user_id) REFERENCES users(id) ON DELETE SET NULL,
    ADD CONSTRAINT families_mother_user_fk
        FOREIGN KEY (mother_user_id) REFERENCES users(id) ON DELETE SET NULL;
