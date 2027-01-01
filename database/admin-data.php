<?php
require_once __DIR__ . '/../config/conn.php';

function getAdminOverview($conn)
{
    $counts = mysqli_query($conn, "
        SELECT
            (SELECT COUNT(*) FROM users WHERE role = 'student') AS student_count,
            (SELECT COUNT(*) FROM courses WHERE status IN ('open', 'ongoing')) AS active_course_count,
            (SELECT COUNT(*) FROM families) AS family_count,
            (SELECT COUNT(*) FROM users WHERE role = 'student' AND family_id IS NULL) AS unassigned_student_count
    ");

    $unassignedStudents = mysqli_query($conn, "
        SELECT id, full_name, department, photo, created_at
        FROM users u
        WHERE role = 'student' AND family_id IS NULL
        ORDER BY u.created_at DESC, u.id DESC
        LIMIT 6
    ");

    $courses = mysqli_query($conn, "
        SELECT id, title, enrolled_count, capacity
        FROM courses
        ORDER BY enrolled_count DESC, title
        LIMIT 5
    ");

    return [
        'counts' => mysqli_fetch_assoc($counts),
        'unassigned_students' => mysqli_fetch_all($unassignedStudents, MYSQLI_ASSOC),
        'courses' => mysqli_fetch_all($courses, MYSQLI_ASSOC),
    ];
}

function saveAdminCourse($conn, $courseId, $course)
{
    if ($courseId > 0) {
        $statement = mysqli_prepare($conn, 'UPDATE courses SET title = ?, description = ?, long_description = ?, status = ?, duration = ?, schedule = ?, instructor = ?, capacity = ?, start_date = ?, image = ? WHERE id = ?');
        mysqli_stmt_bind_param(
            $statement,
            'sssssssissi',
            $course['title'],
            $course['description'],
            $course['long_description'],
            $course['status'],
            $course['duration'],
            $course['schedule'],
            $course['instructor'],
            $course['capacity'],
            $course['start_date'],
            $course['image'],
            $courseId
        );
    } else {
        $statement = mysqli_prepare($conn, 'INSERT INTO courses (title, description, long_description, status, duration, schedule, instructor, capacity, enrolled_count, start_date, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?)');
        mysqli_stmt_bind_param(
            $statement,
            'sssssssiss',
            $course['title'],
            $course['description'],
            $course['long_description'],
            $course['status'],
            $course['duration'],
            $course['schedule'],
            $course['instructor'],
            $course['capacity'],
            $course['start_date'],
            $course['image']
        );
    }

    $saved = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);

    return $saved;
}

function deleteAdminCourse($conn, $courseId)
{
    $statement = mysqli_prepare($conn, 'DELETE FROM courses WHERE id = ?');
    mysqli_stmt_bind_param($statement, 'i', $courseId);
    $deleted = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);

    return $deleted;
}

function deleteAdminNews($conn, $newsId)
{
    $statement = mysqli_prepare($conn, 'DELETE FROM news WHERE id = ?');
    mysqli_stmt_bind_param($statement, 'i', $newsId);
    $deleted = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);

    return $deleted;
}

function saveAdminNews($conn, $newsId, $news)
{
    if ($newsId > 0) {
        $statement = mysqli_prepare($conn, 'UPDATE news SET title = ?, summary = ?, body = ?, published_date = ?, category = ?, image = ?, alt_text = ? WHERE id = ?');
        mysqli_stmt_bind_param($statement, 'sssssssi', $news['title'], $news['summary'], $news['body'], $news['published_date'], $news['category'], $news['image'], $news['alt_text'], $newsId);
    } else {
        $statement = mysqli_prepare($conn, 'INSERT INTO news (title, summary, body, published_date, category, image, alt_text) VALUES (?, ?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($statement, 'sssssss', $news['title'], $news['summary'], $news['body'], $news['published_date'], $news['category'], $news['image'], $news['alt_text']);
    }

    $saved = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);

    return $saved;
}
