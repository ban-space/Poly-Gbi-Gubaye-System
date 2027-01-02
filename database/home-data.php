<?php
require_once __DIR__ . '/../config/conn.php';

function getHomeStats($conn)
{
    $result = mysqli_query($conn, '
        SELECT
            (SELECT COUNT(*) FROM users WHERE role = "student") AS student_count,
            (SELECT COUNT(*) FROM courses WHERE status IN ("open", "ongoing")) AS active_course_count,
            (SELECT COUNT(*) FROM families) AS family_count,
            (SELECT COUNT(*) FROM ancestors) AS ancestor_count
    ');

    return mysqli_fetch_assoc($result);
}
