USE polycampus_gibi_gubaye;

UPDATE ancestors
SET image = REPLACE(image, 'assets/images/', 'uploads/defaults/')
WHERE image LIKE 'assets/images/%';

UPDATE families
SET photo = REPLACE(photo, 'assets/images/', 'uploads/defaults/')
WHERE photo LIKE 'assets/images/%';

UPDATE courses
SET image = REPLACE(image, 'assets/images/', 'uploads/defaults/')
WHERE image LIKE 'assets/images/%';

UPDATE news
SET image = REPLACE(image, 'assets/images/', 'uploads/defaults/')
WHERE image LIKE 'assets/images/%';
