<?php
require_once __DIR__ . "/../config/conn.php";

function getAncestors($conn)
{
    $result = mysqli_query($conn, "
        SELECT a.*,
            (SELECT COUNT(*) FROM families f WHERE f.ancestor_id = a.id) AS family_count,
            (SELECT COUNT(*) FROM users u
             JOIN families f ON u.family_id = f.id WHERE f.ancestor_id = a.id) AS member_count
        FROM ancestors a
        ORDER BY a.id
    ");

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getFamilies($conn, $ancestorSlug)
{
    $statement = mysqli_prepare($conn, "
        SELECT f.*, (SELECT COUNT(*) FROM users u WHERE u.family_id = f.id) AS member_count
        FROM families f
        JOIN ancestors a ON a.id = f.ancestor_id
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
        $members = mysqli_query($conn, "SELECT full_name FROM users WHERE family_id = $familyId ORDER BY id LIMIT 4");
        $family['members'] = mysqli_fetch_all($members, MYSQLI_ASSOC);
    }
    unset($family);

    return $families;
}
