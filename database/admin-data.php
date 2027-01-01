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
