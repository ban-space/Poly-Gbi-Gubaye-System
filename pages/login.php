<?php
/**
 * Login Page — ግባ
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/users.php';

// If already logged in, redirect
if (isLoggedIn()) { header('Location: ../index.php'); exit; }

$error = '';
$success = '';

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['demo_role'])) {
        // Demo login — quick login as a specific role for testing
        $role = $_POST['demo_role'];
        foreach ($users as $u) {
            if ($u['role'] === $role) {
                $_SESSION['user'] = $u;
                $_SESSION['enrolled'] = ['mezmur']; // demo enrolled course
                header('Location: ../index.php');
                exit;
            }
        }
    } else {
        $phone_or_email = trim($_POST['phone_email'] ?? '');
        $password = $_POST['password'] ?? '';
        foreach ($users as $u) {
            if (($u['phone'] === $phone_or_email || ($u['email'] ?? '') === $phone_or_email) && $u['password'] === $password) {
                $_SESSION['user'] = $u;
                $_SESSION['enrolled'] = ['mezmur'];
                $success = 'በሰላም ገብተዋል!';
                header('Location: ../index.php');
                exit;
            }
        }
        $error = 'ስልክ ቁጥር/ኢሜይል ወይም የይለፍ ቃል ስህተት ነው';
    }
}

$page_title = 'ግባ';
$hide_nav_auth = true;
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="auth-card">
        <!-- Logo -->
        <div class="auth-logo">
            <img src="<?php echo IMAGES_URL; ?>/logo-placeholder.svg" alt="<?php echo SITE_NAME; ?>" class="auth-logo-img">
            <h1 class="auth-title font-serif"><?php echo SITE_NAME; ?></h1>
            <p class="auth-subtitle"><?php echo SITE_FULL_NAME; ?></p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error"><i data-lucide="alert-circle" class="icon-sm"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label class="form-label" for="phone_email">ስልክ ቁጥር ወይም ኢሜይል</label>
                <input type="text" id="phone_email" name="phone_email" class="form-input" placeholder="0911 234 567" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">የይለፍ ቃል</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">ግባ</button>
            <a href="#" class="auth-link">የይለፍ ቃልዎን ረሱ?</a>
        </form>

        <div class="auth-divider"><span>ወይም</span></div>

        <!-- Demo Login Buttons (for testing) -->
        <div class="demo-login">
            <p class="demo-login-label">ለሙከራ፦ እንደ ተጠቃሚ ግባ</p>
            <div class="demo-login-buttons">
                <form method="POST" style="display:inline"><button type="submit" name="demo_role" value="student" class="btn btn-secondary btn-sm">ተማሪ</button></form>
                <form method="POST" style="display:inline"><button type="submit" name="demo_role" value="leader" class="btn btn-secondary btn-sm">መሪ</button></form>
                <form method="POST" style="display:inline"><button type="submit" name="demo_role" value="admin" class="btn btn-secondary btn-sm">አስተዳዳሪ</button></form>
            </div>
        </div>

        <div class="auth-footer">
            አዲስ ተጠቃሚ? <a href="signup.php" class="auth-footer-link">ተመዝገብ</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
