<?php
require __DIR__ . "/../config/conn.php";

$ancestors = require __DIR__ . "/../data/ancestors.php";
$families = require __DIR__ . "/../data/families.php";
$courses = require __DIR__ . "/../data/courses.php";
$news = require __DIR__ . "/../data/news.php";

function findId($conn, $sql, $value)
{
    $statement = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($statement, "s", $value);
    mysqli_stmt_execute($statement);
    mysqli_stmt_bind_result($statement, $id);
    $found = mysqli_stmt_fetch($statement);
    mysqli_stmt_close($statement);

    return $found ? $id : null;
}

try {
    mysqli_begin_transaction($conn);

    foreach ($ancestors as $ancestor) {
        $id = findId($conn, "SELECT id FROM ancestors WHERE slug = ?", $ancestor["id"]);
        if ($id !== null) {
            continue;
        }
        $statement = mysqli_prepare($conn,
            "INSERT INTO ancestors (slug, name, description, image) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($statement, "ssss",
            $ancestor["id"], $ancestor["name"], $ancestor["description"], $ancestor["image"]
        );
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    }

    foreach ($families as $family) {
        $id = findId($conn, "SELECT id FROM families WHERE slug = ?", $family["id"]);
        if ($id !== null) {
            continue;
        }
        $ancestorId = findId($conn, "SELECT id FROM ancestors WHERE slug = ?", $family["ancestor"]);
        if ($ancestorId === null) {
            throw new RuntimeException("Ancestor missing for family " . $family["id"]);
        }
        $father = $family["father"] === "ስም ያልተሞላ" ? null : $family["father"];
        $mother = $family["mother"] === "ስም ያልተሞላ" ? null : $family["mother"];
        $statement = mysqli_prepare($conn,
            "INSERT INTO families (ancestor_id, slug, name, father_name, mother_name, photo)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($statement, "isssss",
            $ancestorId, $family["id"], $family["name"], $father, $mother, $family["photo"]
        );
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    }

    foreach ($courses as $course) {
        $id = findId($conn, "SELECT id FROM courses WHERE title = ? LIMIT 1", $course["title"]);
        if ($id !== null) {
            continue;
        }
        $students = explode("/", $course["students"]);
        $enrolled = (int) $students[0];
        $capacity = (int) ($students[1] ?? 0);
        $statement = mysqli_prepare($conn,
            "INSERT INTO courses (title, description, status, duration, schedule, instructor, capacity, enrolled_count, image)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($statement, "ssssssiis",
            $course["title"], $course["description"], $course["status"], $course["duration"],
            $course["schedule"], $course["instructor"], $capacity, $enrolled, $course["image"]
        );
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    }

    $skipped = 0;
    foreach ($news as $story) {
        $id = findId($conn, "SELECT id FROM news WHERE title = ? LIMIT 1", $story["title"]);
        $body = $story["body"] ?? $story["summary"];
        if ($id !== null) {
            $statement = mysqli_prepare($conn, "UPDATE news SET body = ? WHERE id = ?");
            mysqli_stmt_bind_param($statement, "si", $body, $id);
            mysqli_stmt_execute($statement);
            mysqli_stmt_close($statement);
            continue;
        }
        if (empty($story["published_date"])) {
            $skipped++;
            continue;
        }
        $statement = mysqli_prepare($conn,
            "INSERT INTO news (title, summary, body, published_date, category, image, alt_text)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($statement, "sssssss",
            $story["title"], $story["summary"], $body, $story["published_date"],
            $story["category"], $story["image"], $story["alt"]
        );
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    }

    mysqli_commit($conn);
    echo "Seed completed. Skipped news with unrecognized dates: " . $skipped . PHP_EOL;
} catch (Throwable $error) {
    mysqli_rollback($conn);
    http_response_code(500);
    echo "Seed failed: " . htmlspecialchars($error->getMessage()) . PHP_EOL;
}
