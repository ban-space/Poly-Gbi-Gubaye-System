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

function assignAdminStudentToFamily($conn, $studentId, $familyId)
{
    $familyCheck = mysqli_prepare($conn, 'SELECT id FROM families WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($familyCheck, 'i', $familyId);
    mysqli_stmt_execute($familyCheck);
    $familyExists = mysqli_stmt_get_result($familyCheck)->num_rows === 1;
    mysqli_stmt_close($familyCheck);
    if (!$familyExists) {
        return false;
    }

    $statement = mysqli_prepare($conn, '
        UPDATE users
        SET family_id = ?
        WHERE id = ? AND role = "student" AND family_id IS NULL
    ');
    mysqli_stmt_bind_param($statement, 'ii', $familyId, $studentId);
    $saved = mysqli_stmt_execute($statement) && mysqli_stmt_affected_rows($statement) === 1;
    mysqli_stmt_close($statement);

    return $saved;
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

function getAdminFamilyDirectory($conn)
{
    $result = mysqli_query($conn, '
        SELECT f.id, f.slug, f.name, f.photo, f.ancestor_id, a.name AS ancestor_name,
            father.full_name AS father_name, father.photo AS father_photo,
            mother.full_name AS mother_name, mother.photo AS mother_photo,
            (SELECT COUNT(*) FROM users u WHERE u.family_id = f.id AND u.role = "student") AS member_count
        FROM families f
        JOIN ancestors a ON a.id = f.ancestor_id
        LEFT JOIN users father ON father.id = f.father_user_id
        LEFT JOIN users mother ON mother.id = f.mother_user_id
        ORDER BY a.id, f.name
    ');

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getAdminAncestors($conn)
{
    $result = mysqli_query($conn, 'SELECT id, name, image FROM ancestors ORDER BY name');

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getAdminAnnouncements($conn)
{
    $result = mysqli_query($conn, '
        SELECT ca.id, ca.course_id, ca.title, ca.body, ca.published_date,
            COALESCE(c.title, "ሁሉም ተማሪዎች") AS audience
        FROM course_announcements ca
        LEFT JOIN courses c ON c.id = ca.course_id
        ORDER BY ca.published_date DESC, ca.id DESC
    ');

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function saveAdminAnnouncement($conn, $announcement)
{
    $statement = mysqli_prepare($conn, '
        INSERT INTO course_announcements (course_id, title, body, published_date, audience)
        VALUES (?, ?, ?, ?, ?)
    ');
    mysqli_stmt_bind_param(
        $statement,
        'issss',
        $announcement['course_id'],
        $announcement['title'],
        $announcement['body'],
        $announcement['published_date'],
        $announcement['audience']
    );
    $saved = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);

    return $saved;
}

function deleteAdminAnnouncement($conn, $announcementId)
{
    $statement = mysqli_prepare($conn, 'DELETE FROM course_announcements WHERE id = ?');
    mysqli_stmt_bind_param($statement, 'i', $announcementId);
    $deleted = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);

    return $deleted;
}

function getAdminStudents($conn)
{
    $result = mysqli_query($conn, '
        SELECT u.id, u.full_name, u.photo, u.phone, u.email, u.department, u.academic_year,
            f.name AS family_name
        FROM users u
        LEFT JOIN families f ON f.id = u.family_id
        WHERE u.role = "student"
        ORDER BY u.full_name
    ');

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getAdminFamilyById($conn, $familyId)
{
    $statement = mysqli_prepare($conn, '
        SELECT f.*, a.name AS ancestor_name, a.slug AS ancestor_slug,
            father.full_name AS father_name, father.photo AS father_photo,
            mother.full_name AS mother_name, mother.photo AS mother_photo
        FROM families f
        JOIN ancestors a ON a.id = f.ancestor_id
        LEFT JOIN users father ON father.id = f.father_user_id
        LEFT JOIN users mother ON mother.id = f.mother_user_id
        WHERE f.id = ?
        LIMIT 1
    ');
    mysqli_stmt_bind_param($statement, 'i', $familyId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $family = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($statement);

    return $family;
}

function getAdminFamilyMembers($conn, $familyId)
{
    $statement = mysqli_prepare($conn, '
        SELECT id, full_name, department, academic_year, photo
        FROM users
        WHERE family_id = ? AND role = "student"
        ORDER BY full_name
    ');
    mysqli_stmt_bind_param($statement, 'i', $familyId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $members = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $members;
}

function getAdminFamilyLeaders($conn, $gender)
{
    $statement = mysqli_prepare($conn, 'SELECT id, full_name FROM users WHERE role = "leader" AND gender = ? ORDER BY full_name');
    mysqli_stmt_bind_param($statement, 's', $gender);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $leaders = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $leaders;
}

function updateAdminFamily($conn, $familyId, $name, $fatherUserId, $motherUserId)
{
    foreach ([['id' => $fatherUserId, 'gender' => 'male'], ['id' => $motherUserId, 'gender' => 'female']] as $parent) {
        if ($parent['id'] === null) {
            continue;
        }

        $check = mysqli_prepare($conn, 'SELECT id FROM users WHERE id = ? AND role = "leader" AND gender = ? LIMIT 1');
        mysqli_stmt_bind_param($check, 'is', $parent['id'], $parent['gender']);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        $isLeader = mysqli_stmt_num_rows($check) > 0;
        mysqli_stmt_close($check);
        if (!$isLeader) {
            return false;
        }
    }

    $statement = mysqli_prepare($conn, 'UPDATE families SET name = ?, father_user_id = ?, mother_user_id = ? WHERE id = ?');
    mysqli_stmt_bind_param($statement, 'siii', $name, $fatherUserId, $motherUserId, $familyId);
    $updated = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);

    return $updated;
}
