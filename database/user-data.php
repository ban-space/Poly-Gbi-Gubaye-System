<?php
require_once __DIR__ . '/../config/conn.php';

function getUserByPhone($conn, $phone)
{
    $statement = mysqli_prepare($conn, 'SELECT id, full_name, photo, password_hash, role FROM users WHERE phone = ? LIMIT 1');
    mysqli_stmt_bind_param($statement, 's', $phone);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $user = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($statement);

    return $user;
}

function userPhoneExists($conn, $phone)
{
    $statement = mysqli_prepare($conn, 'SELECT id FROM users WHERE phone = ? LIMIT 1');
    mysqli_stmt_bind_param($statement, 's', $phone);
    mysqli_stmt_execute($statement);
    mysqli_stmt_store_result($statement);
    $exists = mysqli_stmt_num_rows($statement) > 0;
    mysqli_stmt_close($statement);

    return $exists;
}

function createStudentUser($conn, $fullName, $phone, $email, $gender, $department, $academicYear, $passwordHash, $photoPath)
{
    $statement = mysqli_prepare($conn, '
        INSERT INTO users (full_name, phone, email, gender, department, academic_year, password_hash, family_id, photo)
        VALUES (?, ?, ?, ?, ?, ?, ?, NULL, ?)
    ');
    mysqli_stmt_bind_param($statement, 'ssssssss', $fullName, $phone, $email, $gender, $department, $academicYear, $passwordHash, $photoPath);

    if (!mysqli_stmt_execute($statement)) {
        mysqli_stmt_close($statement);
        return false;
    }

    $userId = mysqli_insert_id($conn);
    mysqli_stmt_close($statement);

    return $userId;
}
