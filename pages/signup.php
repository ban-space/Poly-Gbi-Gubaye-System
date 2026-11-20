<?php
/**
 * Sign Up Page — ተመዝገብ
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../data/families.php';

if (isLoggedIn()) { header('Location: ../index.php'); exit; }

$departments = ['ሶፍትዌር ምህንድስና','ኤሌክትሪካል ምህንድስና','ሲቪል ምህንድስና','ሜካኒካል ምህንድስና','ኮምፒውተር ሳይንስ','ኬሚካል ምህንድስና','አርክቴክቸር','የውሃ ሀብት ምህንድስና'];
$years = ['1ኛ ዓመት','2ኛ ዓመት','3ኛ ዓመት','4ኛ ዓመት','5ኛ ዓመት'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO: Real registration — for now just demo redirect
    $name = trim($_POST['full_name'] ?? '');
    if (!empty($name)) {
        $_SESSION['user'] = [
            'id' => 'new_user', 'name' => $name, 'role' => 'student',
            'phone' => $_POST['phone'] ?? '', 'email' => $_POST['email'] ?? '',
            'gender' => $_POST['gender'] ?? 'ወንድ', 'department' => $_POST['department'] ?? '',
            'year' => $_POST['year'] ?? '', 'familyId' => 'melaekt-2',
            'joined' => 'ኅዳር 2017',
        ];
        $_SESSION['enrolled'] = [];
        header('Location: ../index.php');
        exit;
    }
    $error = 'ሙሉ ስምዎን ያስገቡ';
}

$page_title = 'ተመዝገብ';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-page">
    <div class="auth-card auth-card-wide">
        <div class="auth-logo">
            <img src="<?php echo IMAGES_URL; ?>/logo-placeholder.svg" alt="" class="auth-logo-img">
            <h1 class="auth-title font-serif">አዲስ መለያ ይፍጠሩ</h1>
            <p class="auth-subtitle"><?php echo SITE_FULL_NAME; ?></p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error"><i data-lucide="alert-circle" class="icon-sm"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="full_name">ሙሉ ስም *</label>
                    <input type="text" id="full_name" name="full_name" class="form-input" placeholder="ሙሉ ስምዎን ያስገቡ" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">ስልክ ቁጥር *</label>
                    <input type="tel" id="phone" name="phone" class="form-input" placeholder="0911 234 567" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="email">ኢሜይል <span class="form-optional">(አማራጭ)</span></label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="email@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="gender">ጾታ *</label>
                    <select id="gender" name="gender" class="form-select" required>
                        <option value="">ይምረጡ</option>
                        <option value="ወንድ">ወንድ</option>
                        <option value="ሴት">ሴት</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="department">ዲፓርትመንት *</label>
                    <select id="department" name="department" class="form-select" required>
                        <option value="">ይምረጡ</option>
                        <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="year">የትምህርት ዓመት *</label>
                    <select id="year" name="year" class="form-select" required>
                        <option value="">ይምረጡ</option>
                        <?php foreach ($years as $y): ?>
                        <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="password">የይለፍ ቃል *</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="confirm_password">የይለፍ ቃል ያረጋግጡ *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" placeholder="••••••••" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="photo">ፎቶ <span class="form-optional">(አማራጭ)</span></label>
                <input type="file" id="photo" name="photo" class="form-input" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">ተመዝገብ</button>
        </form>

        <div class="auth-footer">
            ቀድሞ መለያ አለዎት? <a href="login.php" class="auth-footer-link">ግባ</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
