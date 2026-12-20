<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>የተጠቃሚ ምዝገባ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/signup.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
    <script src="../assets/js/header.js" defer></script>
</head>
<body class="signup-page">
        <?php $activePage = "signup.php"; $basePath = "../"; include __DIR__ . "/../components/header.php"; ?>
    <div class="page-container">
        <div class="register-card">
            <form>
                <div class="form-group">
                    <label>ሙሉ ስም</label>
                    <input type="text" id="name" name="name" placeholder="ለምሳሌ፡ አበበ ከበደ" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>ስልክ ቁጥር</label>
                        <input type="tel" placeholder="09xxxxxxxx" required>
                    </div>

                    <div class="form-group">
                        <label>ኢሜይል<span class="optional">አማራጭ</span></label>
                        <input type="email" id="email" name="email" placeholder="ኢሜይል አድራሻ">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>ጾታ</label>
                        <select required>
                            <option value="">ጾታ ይምረጡ</option>
                            <option value="male">ወንድ</option>
                            <option value="female">ሴት</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>ዲፓርትመንት</label>
                        <select required>
                            <option value="">ዲፓርትመንት ይምረጡ</option>
                            <option>ሶፍትዌር ምህንድስና</option>
                            <option>ኤሌክትሪካል ምህንድስና</option>
                            <option>ሲቪል ምህንድስና</option>
                            <option>ሜካኒካል ምህንድስና</option>
                            <option>ኮምፒውተር ሳይንስ</option>
                            <option>ኬሚካል ምህንድስና</option>
                            <option>አርክቴክቸር</option>
                            <option>የውሃ ሃብት ምህንድስና</option>
                        </select>
                    </div>
                </div>

                <div class="year-selection">
                    <label>የትምህርት ዘመን/ዓመት</label>
                    <div class="year-options">
                        <button type="button" class="year-option">1ኛ</button>
                        <button type="button" class="year-option">2ኛ</button>
                        <button type="button" class="year-option">3ኛ</button>
                        <button type="button" class="year-option">4ኛ</button>
                        <button type="button" class="year-option">5ኛ</button>
                    </div>
                    <input type="hidden" name="year" id="year" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>የይለፍ ቃል</label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" placeholder="ቢያንስ 6 ቁልፎች" minlength="6" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>የይለፍ ቃል ያረጋግጡ</label>
                        <div class="password-input">
                            <input type="password" id="confirmPassword" name="confirm-password" placeholder="የይለፍ ቃሉን ይድገሙ" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-button">ተመዝገብ</button>
                
            </form>
        </div>
    </div>
<?php include __DIR__ . "/../components/footer.php"; ?>
</body>
</html>