<?php
require_once __DIR__ . '/../utils/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;
}

$phone = preg_replace('/[\s-]+/', '', $_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

if ($phone === '' || $password === '') {
    $_SESSION['login_error'] = 'ስልክ ቁጥርዎን እና የይለፍ ቃልዎን ያስገቡ።';
    header('Location: ../pages/login.php');
    exit;
}

require_once __DIR__ . '/../config/conn.php';
$statement = mysqli_prepare($conn, 'SELECT id, full_name, photo, password_hash, role FROM users WHERE phone = ? LIMIT 1');
mysqli_stmt_bind_param($statement, 's', $phone);
mysqli_stmt_execute($statement);
$result = mysqli_stmt_get_result($statement);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($statement);

if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['login_error'] = 'ስልክ ቁጥሩ ወይም የይለፍ ቃሉ ትክክል አይደለም።';
    header('Location: ../pages/login.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['photo'] = $user['photo'];
$_SESSION['role'] = $user['role'];

if ($user['role'] === 'leader') {
    header('Location: ../pages/leader.php');
    exit;
}

if ($user['role'] === 'admin') {
    header('Location: ../admin/index.php');
    exit;
}

header('Location: ../index.php');
exit;
