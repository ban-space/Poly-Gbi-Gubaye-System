<?php
require_once __DIR__ . '/../utils/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/signup.php');
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$phone = preg_replace('/[\s-]+/', '', $_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$gender = $_POST['gender'] ?? '';
$department = $_POST['department'] ?? '';
$academicYear = $_POST['academic_year'] ?? '';
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$departments = [
    'ሶፍትዌር ምህንድስና',
    'ኤሌክትሪካል ምህንድስና',
    'ሲቪል ምህንድስና',
    'ሜካኒካል ምህንድስና',
    'ኮምፒውተር ሳይንስ',
    'ኬሚካል ምህንድስና',
    'አርክቴክቸር',
    'የውሃ ሃብት ምህንድስና',
];
$academicYears = ['1ኛ', '2ኛ', '3ኛ', '4ኛ', '5ኛ'];
$error = '';

if ($fullName === '' || mb_strlen($fullName, 'UTF-8') > 200) {
    $error = 'እባክዎ ትክክለኛ ሙሉ ስም ያስገቡ።';
} elseif (!preg_match('/^(09\d{8}|\+2519\d{8})$/', $phone)) {
    $error = 'ትክክለኛ የስልክ ቁጥር ያስገቡ።';
} elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'እባክዎ ትክክለኛ ኢሜይል ያስገቡ።';
} elseif (!in_array($gender, ['male', 'female'], true)) {
    $error = 'ጾታ ይምረጡ።';
} elseif (!in_array($department, $departments, true)) {
    $error = 'ዲፓርትመንት ይምረጡ።';
} elseif (!in_array($academicYear, $academicYears, true)) {
    $error = 'የትምህርት ዘመን ይምረጡ።';
} elseif (strlen($password) < 6) {
    $error = 'የይለፍ ቃል ቢያንስ 6 ቁምፊዎች ይኑሩት።';
} elseif ($password !== $confirmPassword) {
    $error = 'የይለፍ ቃሎቹ አይመሳሰሉም።';
}

$photoPath = null;
$photoFile = $_FILES['photo'] ?? null;
if ($error === '' && $photoFile && $photoFile['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($photoFile['error'] !== UPLOAD_ERR_OK) {
        $error = 'ፎቶውን መቀበል አልተቻለም። እንደገና ይሞክሩ።';
    } elseif ($photoFile['size'] > 3 * 1024 * 1024) {
        $error = 'ፎቶው ከ3 MB መብለጥ የለበትም።';
    } else {
        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($photoFile['tmp_name']);
        $imageTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($imageTypes[$mimeType])) {
            $error = 'JPG፣ PNG ወይም WEBP ፎቶ ይምረጡ።';
        }
    }
}

if ($error === '') {
    require_once __DIR__ . '/../config/conn.php';

    $statement = mysqli_prepare($conn, 'SELECT id FROM users WHERE phone = ? LIMIT 1');
    mysqli_stmt_bind_param($statement, 's', $phone);
    mysqli_stmt_execute($statement);
    $existingUser = mysqli_stmt_get_result($statement);
    $phoneExists = mysqli_num_rows($existingUser) > 0;
    mysqli_stmt_close($statement);

    if ($phoneExists) {
        $error = 'ይህ ስልክ ቁጥር አስቀድሞ ተመዝግቧል።';
    }
}

if ($error === '' && $photoFile && $photoFile['error'] === UPLOAD_ERR_OK) {
    $uploadDirectory = __DIR__ . '/../uploads/users';
    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        $error = 'የፎቶ ማስቀመጫ ቦታ አልተዘጋጀም።';
    } else {
        $photoName = bin2hex(random_bytes(16)) . '.' . $imageTypes[$mimeType];
        if (move_uploaded_file($photoFile['tmp_name'], $uploadDirectory . '/' . $photoName)) {
            $photoPath = 'uploads/users/' . $photoName;
        } else {
            $error = 'ፎቶውን ማስቀመጥ አልተቻለም።';
        }
    }
}

if ($error === '') {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $emailValue = $email === '' ? null : $email;
    $statement = mysqli_prepare($conn, '
        INSERT INTO users (full_name, phone, email, gender, department, academic_year, password_hash, family_id, photo)
        VALUES (?, ?, ?, ?, ?, ?, ?, NULL, ?)
    ');
    mysqli_stmt_bind_param($statement, 'ssssssss', $fullName, $phone, $emailValue, $gender, $department, $academicYear, $passwordHash, $photoPath);

    if (mysqli_stmt_execute($statement)) {
        $userId = mysqli_insert_id($conn);
        mysqli_stmt_close($statement);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['full_name'] = $fullName;
        $_SESSION['role'] = 'student';
        header('Location: ../index.php');
        exit;
    }

    mysqli_stmt_close($statement);
    if ($photoPath !== null) {
        unlink(__DIR__ . '/../' . $photoPath);
    }
    $error = 'ምዝገባውን ማጠናቀቅ አልተቻለም። እባክዎ እንደገና ይሞክሩ።';
}

$_SESSION['signup_error'] = $error;
$_SESSION['signup_old'] = [
    'full_name' => $fullName,
    'phone' => $phone,
    'email' => $email,
    'gender' => $gender,
    'department' => $department,
    'academic_year' => $academicYear,
];
header('Location: ../pages/signup.php');
exit;
