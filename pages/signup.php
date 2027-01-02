<?php
require_once __DIR__ . '/../utils/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$error = $_SESSION['signup_error'] ?? '';
$old = $_SESSION['signup_old'] ?? [];
unset($_SESSION['signup_error'], $_SESSION['signup_old']);
$activePage = '';
$basePath = '../';
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>መለያ ይፍጠሩ | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/signup.css">
    <script src="../assets/js/header.js" defer></script>
    <script src="../assets/js/signup.js" defer></script>
</head>
<body class="signup-page">
    <?php include __DIR__ . '/../components/header.php'; ?>
    <main class="page-container">
        <section class="register-card">
            <h1>አዲስ መለያ ይፍጠሩ</h1>
            <p class="account-intro">የግቢ ጉባኤያችን አባል ለመሆን የሚከተለውን ቅጽ ይሙሉ።</p>
            <?php if ($error !== ''): ?>
                <p class="form-message form-message--error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form action="../handlers/signup.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="full_name">ሙሉ ስም</label>
                    <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>" placeholder="ለምሳሌ፡ አበበ ከበደ" maxlength="200" autocomplete="name" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">ስልክ ቁጥር</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" placeholder="09xxxxxxxx or 07xxxxxxxx" autocomplete="tel" inputmode="numeric" pattern="(09|07)[0-9]{8}" minlength="10" maxlength="10" title="ስልክ ቁጥሩ በ09 ወይም 07 መጀመር እና 10 ቁጥር መሆን አለበት።" required>
                    </div>
                    <div class="form-group">
                        <label for="email">ኢሜይል <span class="optional">አማራጭ</span></label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="ኢሜይል አድራሻ" autocomplete="email">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">ጾታ</label>
                        <select id="gender" name="gender" required>
                            <option value="">ጾታ ይምረጡ</option>
                            <option value="male"<?= ($old['gender'] ?? '') === 'male' ? ' selected' : '' ?>>ወንድ</option>
                            <option value="female"<?= ($old['gender'] ?? '') === 'female' ? ' selected' : '' ?>>ሴት</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="department">ዲፓርትመንት</label>
                        <select id="department" name="department" required>
                            <option value="">ዲፓርትመንት ይምረጡ</option>
                            <?php
                            $departments = [
                                'ሶፍትዌር ምህንድስና', 'ኤሌክትሪካል ምህንድስና', 'ሲቪል ምህንድስና',
                                'ሜካኒካል ምህንድስና', 'ኮምፒውተር ሳይንስ', 'ኬሚካል ምህንድስና',
                                'አርክቴክቸር', 'የውሃ ሃብት ምህንድስና',
                            ];
                            foreach ($departments as $department):
                            ?>
                                <option value="<?= htmlspecialchars($department) ?>"<?= ($old['department'] ?? '') === $department ? ' selected' : '' ?>><?= htmlspecialchars($department) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="year-selection">
                    <label>የትምህርት ዘመን/ዓመት</label>
                    <div class="year-options">
                        <?php foreach (['1ኛ', '2ኛ', '3ኛ', '4ኛ', '5ኛ'] as $year): ?>
                            <button type="button" class="year-option<?= ($old['academic_year'] ?? '') === $year ? ' is-selected' : '' ?>" data-year="<?= htmlspecialchars($year) ?>"><?= htmlspecialchars($year) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" name="academic_year" id="academic_year" value="<?= htmlspecialchars($old['academic_year'] ?? '') ?>" required>
                </div>

                <div class="form-group profile-photo-field">
                    <label for="photo">የመገለጫ ፎቶ <span class="optional">አማራጭ</span></label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                    <small>JPG፣ PNG ወይም WEBP፤ እስከ 3 MB</small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">የይለፍ ቃል</label>
                        <input type="password" id="password" name="password" placeholder="ቢያንስ 6 ቁምፊዎች" minlength="6" autocomplete="new-password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">የይለፍ ቃል ያረጋግጡ</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="የይለፍ ቃሉን ይድገሙ" autocomplete="new-password" required>
                    </div>
                </div>

                <button type="submit" class="submit-button">ተመዝገብ</button>
            </form>
            <p class="account-switch">መለያ አለዎት? <a href="login.php">ግባ</a></p>
        </section>
    </main>
</body>
</html>
