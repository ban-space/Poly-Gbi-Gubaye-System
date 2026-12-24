<?php
require_once __DIR__ . "/../config/conn.php";

function getCourses($conn)
{
    $result = mysqli_query($conn, "SELECT * FROM courses ORDER BY id");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getCourseById($conn, $courseId)
{
    $statement = mysqli_prepare($conn, "SELECT * FROM courses WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "i", $courseId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $course = mysqli_fetch_assoc($result);
    mysqli_stmt_close($statement);

    return $course ?: null;
}

function getOtherCourses($conn, $excludeCourseId, $limit = 3)
{
    $statement = mysqli_prepare($conn, "SELECT * FROM courses WHERE id != ? ORDER BY id LIMIT ?");
    mysqli_stmt_bind_param($statement, "ii", $excludeCourseId, $limit);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $courses = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $courses;
}

function getCourseLessons($conn, $courseId)
{
    $statement = mysqli_prepare($conn, "SELECT * FROM course_lessons WHERE course_id = ? ORDER BY sort_order, id");
    mysqli_stmt_bind_param($statement, "i", $courseId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $lessons = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $lessons;
}

function getCourseMaterials($conn, $courseId)
{
    $statement = mysqli_prepare($conn, "SELECT * FROM course_materials WHERE course_id = ? ORDER BY sort_order, id");
    mysqli_stmt_bind_param($statement, "i", $courseId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $materials = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $materials;
}

function getCourseAnnouncements($conn, $courseId)
{
    $statement = mysqli_prepare($conn,
        "SELECT * FROM course_announcements WHERE course_id IS NULL OR course_id = ? ORDER BY published_date DESC, id DESC"
    );
    mysqli_stmt_bind_param($statement, "i", $courseId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $announcements = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $announcements;
}

function isUserEnrolled($conn, $userId, $courseId)
{
    if (!$userId) {
        return false;
    }
    $statement = mysqli_prepare($conn, "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "ii", $userId, $courseId);
    mysqli_stmt_execute($statement);
    mysqli_stmt_store_result($statement);
    $enrolled = mysqli_stmt_num_rows($statement) > 0;
    mysqli_stmt_close($statement);

    return $enrolled;
}

function enrollUserInCourse($conn, $userId, $courseId)
{
    if (!$userId) {
        return ['ok' => false, 'message' => 'ለመመዝገብ መጀመሪያ ይግቡ።'];
    }

    if (isUserEnrolled($conn, $userId, $courseId)) {
        return ['ok' => true, 'message' => 'ቀድሞውኑ በዚህ ኮርስ ተመዝግበዋል።'];
    }

    $course = getCourseById($conn, $courseId);
    if (!$course) {
        return ['ok' => false, 'message' => 'ኮርሱ አልተገኘም።'];
    }

    if ($course['status'] === 'closed' || (int) $course['enrolled_count'] >= (int) $course['capacity']) {
        return ['ok' => false, 'message' => 'የዚህ ኮርስ ምዝገባ ተዘግቷል።'];
    }

    mysqli_begin_transaction($conn);
    try {
        $stmtInsert = mysqli_prepare($conn, "INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmtInsert, "ii", $userId, $courseId);
        mysqli_stmt_execute($stmtInsert);
        mysqli_stmt_close($stmtInsert);

        $stmtUpdate = mysqli_prepare($conn, "UPDATE courses SET enrolled_count = enrolled_count + 1 WHERE id = ?");
        mysqli_stmt_bind_param($stmtUpdate, "i", $courseId);
        mysqli_stmt_execute($stmtUpdate);
        mysqli_stmt_close($stmtUpdate);

        mysqli_commit($conn);
        return ['ok' => true, 'message' => 'በተሳካ ሁኔታ ተመዝግበዋል!'];
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        return ['ok' => false, 'message' => 'ምዝገባው አልተሳካም። እባክዎ ደግመው ይሞክሩ።'];
    }
}

function getNews($conn, $limit = null)
{
    $sql = "SELECT * FROM news ORDER BY published_date DESC, id DESC";
    if ($limit !== null) {
        $sql .= " LIMIT " . (int) $limit;
    }
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
