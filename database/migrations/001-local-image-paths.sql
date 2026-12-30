USE polycampus_gibi_gubaye;

UPDATE ancestors
SET image = 'assets/images/beteseb.webp'
WHERE image LIKE 'https://images.unsplash.com/%';

UPDATE families
SET photo = 'assets/images/lalibela.jpg'
WHERE photo LIKE 'https://images.unsplash.com/%';

UPDATE courses
SET image = CASE
    WHEN image LIKE '%photo-1703292227601-d57b5b845c14%' THEN 'assets/images/books.webp'
    WHEN image LIKE '%photo-1787374813571-cba90abd1705%' THEN 'assets/images/books.webp'
    WHEN image LIKE '%photo-1608476268330-4d92ca748034%' THEN 'assets/images/lalibela.jpg'
    WHEN image LIKE '%photo-1564101183558-eacfd7e02d4f%' THEN 'assets/images/books.webp'
    WHEN image LIKE '%photo-1768590284565-e9f67a7c4205%' THEN 'assets/images/beteseb.webp'
    WHEN image LIKE '%photo-1784708227096-17b95c01dc50%' THEN 'assets/images/prayer.webp'
    ELSE image
END
WHERE image LIKE 'https://images.unsplash.com/%';

UPDATE news
SET image = CASE
    WHEN image LIKE '%photo-1542006383803-533e12bdc13b%' THEN 'assets/images/meskel.webp'
    WHEN image LIKE '%photo-1648301033733-44554c74ec50%' THEN 'assets/images/beteseb.webp'
    WHEN image LIKE '%photo-1703292227601-d57b5b845c14%' THEN 'assets/images/books.webp'
    WHEN image LIKE '%photo-1758270704840-0ac001215b55%' THEN 'assets/images/tools.webp'
    WHEN image LIKE '%photo-1572644973628-e9be84915d59%' THEN 'assets/images/lalibela.jpg'
    ELSE image
END
WHERE image LIKE 'https://images.unsplash.com/%';
