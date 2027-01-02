<?php
require_once __DIR__ . '/../utils/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
$activePage = '';
$basePath = '../';
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ግባ | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/signup.css">
    <script src="../assets/js/header.js" defer></script>
</head>
<body class="signup-page login-page">
    <?php include __DIR__ . '/../components/header.php'; ?>
    <main class="page-container">
        <section class="register-card login-card">
            <h1>እንኳን ደህና መጡ</h1>
            <p class="account-intro">ወደ መለያዎ ለመግባት መረጃዎን ያስገቡ።</p>
            <?php if ($error !== ''): ?>
                <p class="form-message form-message--error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form action="../handlers/login.php" method="post">
                <div class="form-group">
                    <label for="phone">ስልክ ቁጥር</label>
                    <input type="tel" id="phone" name="phone" placeholder="09xxxxxxxx or 07xxxxxxxx" autocomplete="tel" inputmode="numeric" pattern="(09|07)[0-9]{8}" minlength="10" maxlength="10" title="ስልክ ቁጥሩ በ09 ወይም 07 መጀመር እና 10 ቁጥር መሆን አለበት።" required>
                </div>
                <div class="form-group">
                    <label for="password">የይለፍ ቃል</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="submit-button">ግባ</button>
            </form>
            <p class="account-switch">አዲስ ተጠቃሚ? <a href="signup.php">ተመዝገብ</a></p>
        </section>
    </main>
</body>
</html>
