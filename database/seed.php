<?php
require __DIR__ . "/../config/conn.php";

$ancestors = require __DIR__ . "/../data/ancestors.php";
$families = require __DIR__ . "/../data/families.php";
$courses = require __DIR__ . "/../data/courses.php";
$courseAnnouncements = require __DIR__ . "/../data/course-announcements.php";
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
        $courseId = findId($conn, "SELECT id FROM courses WHERE title = ? LIMIT 1", $course["title"]);
        if ($courseId === null) {
            $students = explode("/", $course["students"]);
            $enrolled = (int) $students[0];
            $capacity = (int) ($students[1] ?? 0);
            $longDesc = $course["long_description"] ?? null;
            $startDate = $course["start_date"] ?? null;
            $statement = mysqli_prepare($conn,
                "INSERT INTO courses (title, description, long_description, status, duration, schedule, instructor, capacity, enrolled_count, start_date, image)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($statement, "sssssssiiss",
                $course["title"], $course["description"], $longDesc, $course["status"], $course["duration"],
                $course["schedule"], $course["instructor"], $capacity, $enrolled, $startDate, $course["image"]
            );
            mysqli_stmt_execute($statement);
            $courseId = mysqli_insert_id($conn);
            mysqli_stmt_close($statement);
        } else {
            $longDesc = $course["long_description"] ?? null;
            $startDate = $course["start_date"] ?? null;
            $statement = mysqli_prepare($conn,
                "UPDATE courses SET long_description = COALESCE(long_description, ?), start_date = COALESCE(start_date, ?) WHERE id = ?"
            );
            mysqli_stmt_bind_param($statement, "ssi", $longDesc, $startDate, $courseId);
            mysqli_stmt_execute($statement);
            mysqli_stmt_close($statement);
        }

        $hasLessons = findId($conn, "SELECT id FROM course_lessons WHERE course_id = ? LIMIT 1", (string) $courseId);
        if ($hasLessons === null && !empty($course["lessons"])) {
            $stmtLesson = mysqli_prepare($conn,
                "INSERT INTO course_lessons (course_id, sort_order, title, lesson_date, location, is_done)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            foreach ($course["lessons"] as $index => $lesson) {
                $order = $index + 1;
                $location = $lesson["location"] ?? "አዳራሽ 3";
                $isDone = !empty($lesson["is_done"]) ? 1 : 0;
                $lessonDate = $lesson["lesson_date"] ?? null;
                mysqli_stmt_bind_param($stmtLesson, "iisssi",
                    $courseId, $order, $lesson["title"], $lessonDate, $location, $isDone
                );
                mysqli_stmt_execute($stmtLesson);
            }
            mysqli_stmt_close($stmtLesson);
        }

        $hasMaterials = findId($conn, "SELECT id FROM course_materials WHERE course_id = ? LIMIT 1", (string) $courseId);
        if ($hasMaterials === null && !empty($course["materials"])) {
            $stmtMaterial = mysqli_prepare($conn,
                "INSERT INTO course_materials (course_id, sort_order, title, file_size, file_kind, file_url)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            foreach ($course["materials"] as $index => $material) {
                $order = $index + 1;
                $kind = $material["file_kind"] ?? "pdf";
                $url = $material["file_url"] ?? "#";
                mysqli_stmt_bind_param($stmtMaterial, "iissss",
                    $courseId, $order, $material["title"], $material["file_size"], $kind, $url
                );
                mysqli_stmt_execute($stmtMaterial);
            }
            mysqli_stmt_close($stmtMaterial);
        }
    }

    foreach ($courseAnnouncements as $announcement) {
        $existing = findId($conn, "SELECT id FROM course_announcements WHERE title = ? LIMIT 1", $announcement["title"]);
        if ($existing !== null) {
            continue;
        }
        $targetCourseId = null;
        if (!empty($announcement["course_title"])) {
            $targetCourseId = findId($conn, "SELECT id FROM courses WHERE title = ? LIMIT 1", $announcement["course_title"]);
        }
        $audience = $announcement["audience"] ?? "የኮርስ ተማሪዎች";
        $stmtAnn = mysqli_prepare($conn,
            "INSERT INTO course_announcements (course_id, title, body, published_date, audience)
             VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmtAnn, "issss",
            $targetCourseId, $announcement["title"], $announcement["body"], $announcement["published_date"], $audience
        );
        mysqli_stmt_execute($stmtAnn);
        mysqli_stmt_close($stmtAnn);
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
