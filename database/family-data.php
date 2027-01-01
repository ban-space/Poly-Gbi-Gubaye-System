<?php
require_once __DIR__ . "/../config/conn.php";

function getAncestors($conn)
{
    $result = mysqli_query($conn, "
        SELECT a.*,
            (SELECT COUNT(*) FROM families f WHERE f.ancestor_id = a.id) AS family_count,
            (SELECT COUNT(*) FROM users u
             JOIN families f ON u.family_id = f.id
             WHERE f.ancestor_id = a.id AND u.role = 'student') AS member_count
        FROM ancestors a
        ORDER BY a.id
    ");

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getFamilies($conn, $ancestorSlug)
{
    $statement = mysqli_prepare($conn, "
        SELECT f.*,
            father.full_name AS father_name,
            father.photo AS father_photo,
            mother.full_name AS mother_name,
            mother.photo AS mother_photo,
            (SELECT COUNT(*) FROM users u WHERE u.family_id = f.id AND u.role = 'student') AS member_count
        FROM families f
        JOIN ancestors a ON a.id = f.ancestor_id
        LEFT JOIN users father ON father.id = f.father_user_id
        LEFT JOIN users mother ON mother.id = f.mother_user_id
        WHERE a.slug = ?
        ORDER BY f.id
    ");
    mysqli_stmt_bind_param($statement, "s", $ancestorSlug);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $families = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    foreach ($families as &$family) {
        $familyId = (int) $family['id'];
        $members = mysqli_query($conn, "SELECT full_name FROM users WHERE family_id = $familyId AND role = 'student' ORDER BY id LIMIT 4");
        $family['members'] = mysqli_fetch_all($members, MYSQLI_ASSOC);
    }
    unset($family);

    return $families;
}

function getFamilyBySlug($conn, $familySlug)
{
    $statement = mysqli_prepare($conn, "
        SELECT f.*,
            a.slug AS ancestor_slug,
            a.name AS ancestor_name,
            father.full_name AS father_name,
            father.photo AS father_photo,
            mother.full_name AS mother_name,
            mother.photo AS mother_photo
        FROM families f
        JOIN ancestors a ON a.id = f.ancestor_id
        LEFT JOIN users father ON father.id = f.father_user_id
        LEFT JOIN users mother ON mother.id = f.mother_user_id
        WHERE f.slug = ?
        LIMIT 1
    ");
    mysqli_stmt_bind_param($statement, "s", $familySlug);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $family = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($statement);

    return $family;
}

function getLeaderFamily($conn, $leaderId)
{
    $statement = mysqli_prepare($conn, "
        SELECT f.*,
            a.name AS ancestor_name,
            father.full_name AS father_name,
            mother.full_name AS mother_name
        FROM families f
        JOIN ancestors a ON a.id = f.ancestor_id
        LEFT JOIN users father ON father.id = f.father_user_id
        LEFT JOIN users mother ON mother.id = f.mother_user_id
        JOIN users u ON f.father_user_id = u.id OR f.mother_user_id = u.id
        WHERE u.id = ? AND u.role = 'leader'
        LIMIT 1
    ");
    mysqli_stmt_bind_param($statement, "i", $leaderId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $family = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($statement);

    return $family;
}

function getLeaderFamilyMembers($conn, $familyId)
{
    $statement = mysqli_prepare($conn, "
        SELECT id, full_name, phone, email, gender, department, academic_year, photo, created_at
        FROM users
        WHERE family_id = ? AND role = 'student'
        ORDER BY full_name
    ");
    mysqli_stmt_bind_param($statement, "i", $familyId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $members = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $members;
}

function getFamilyMembers($conn, $familyId)
{
    $statement = mysqli_prepare($conn, "
        SELECT full_name, department, academic_year, photo
        FROM users
        WHERE family_id = ? AND role = 'student'
        ORDER BY full_name
    ");
    mysqli_stmt_bind_param($statement, "i", $familyId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $members = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($statement);

    return $members;
}
