<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/news-data.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';

$activeAdminPage = 'news';
$newsId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$news = $newsId > 0 ? getNewsById($conn, $newsId) : null;

if ($newsId > 0 && !$news) {
    http_response_code(404);
    exit('News item not found.');
}

$categories = ['አገልግሎት', 'በዓላት', 'ጉባኤ', 'ትምህርት', 'በጎ አድራጎት', 'ጉዞ'];
$ethiopianMonths = ['መስከረም', 'ጥቅምት', 'ኅዳር', 'ታኅሣሥ', 'ጥር', 'የካቲት', 'መጋቢት', 'ሚያዝያ', 'ግንቦት', 'ሰኔ', 'ሐምሌ', 'ነሐሴ', 'ጳጉሜ'];
$defaultEthiopianDate = formatEthiopianDate(date('Y-m-d'));
$ethiopianDate = ['year' => '', 'month' => '', 'day' => ''];
$formattedDate = $news ? formatEthiopianDate($news['published_date']) : $defaultEthiopianDate;
if (preg_match('/^(.+) (\d+), (\d+)$/u', $formattedDate, $dateParts)) {
    $monthIndex = array_search($dateParts[1], $ethiopianMonths, true);
    if ($monthIndex !== false) {
        $ethiopianDate = [
            'year' => $dateParts[3],
            'month' => (string) ($monthIndex + 1),
            'day' => $dateParts[2],
        ];
    }
}

$values = [
    'title' => $news['title'] ?? '',
    'body' => $news['body'] ?? '',
    'category' => $news['category'] ?? $categories[0],
    'alt_text' => $news['alt_text'] ?? '',
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $value) {
        if (isset($_POST[$field])) {
            $values[$field] = trim($_POST[$field]);
        }
    }
    foreach ($ethiopianDate as $field => $value) {
        $ethiopianDate[$field] = trim($_POST['ethiopian_' . $field] ?? '');
    }

    if ($values['title'] === '' || mb_strlen($values['title'], 'UTF-8') > 255) {
        $error = 'የዜናውን ርዕስ በትክክል ያስገቡ።';
    } elseif ($values['body'] === '') {
        $error = 'የዜናውን ይዘት ያስገቡ።';
    } elseif (!in_array($values['category'], $categories, true)) {
        $error = 'የዜናውን ምድብ ይምረጡ።';
    }

    $publishedDate = null;
    if ($error === '') {
        if (in_array('', $ethiopianDate, true)) {
            $error = 'የኢትዮጵያን ዓመት፣ ወር እና ቀን ሙሉ ይምረጡ።';
        } else {
            try {
                $publishedDate = toGregorianDate((int) $ethiopianDate['year'], (int) $ethiopianDate['month'], (int) $ethiopianDate['day']);
            } catch (InvalidArgumentException $exception) {
                $error = 'የኢትዮጵያ ቀኑ ትክክል አይደለም።';
            }
        }
    }

    $imagePath = $news['image'] ?? null;
    $imageFile = $_FILES['image'] ?? null;
    if ($error === '' && $imageFile && $imageFile['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($imageFile['error'] !== UPLOAD_ERR_OK || $imageFile['size'] > 5 * 1024 * 1024) {
            $error = 'ምስሉ 5 MB መብለጥ የለበትም።';
        } else {
            $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($imageFile['tmp_name']);
            $imageTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($imageTypes[$mimeType])) {
                $error = 'JPG፣ PNG ወይም WEBP ምስል ይምረጡ።';
            }
        }
    }

    if ($error === '' && $imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
        $uploadDirectory = __DIR__ . '/../uploads/news';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true)) {
            $error = 'የምስል ማስቀመጫ ቦታ መፍጠር አልተቻለም።';
        } elseif (!is_writable($uploadDirectory)) {
            $error = 'የምስል ማስቀመጫ ቦታ ሊጻፍበት አይችልም።';
        } else {
            $imageName = bin2hex(random_bytes(16)) . '.' . $imageTypes[$mimeType];
            if (move_uploaded_file($imageFile['tmp_name'], $uploadDirectory . '/' . $imageName)) {
                $imagePath = 'uploads/news/' . $imageName;
            } else {
                $error = 'ምስሉን ማስቀመጥ አልተቻለም።';
            }
        }
    }

    if ($error === '') {
        $paragraphs = preg_split('/\R\s*\R/u', $values['body']);
        $paragraphs = array_values(array_filter(array_map('trim', $paragraphs), static fn($paragraph) => $paragraph !== ''));
        $summary = mb_substr($paragraphs[0] ?? $values['body'], 0, 500, 'UTF-8');
        $newsValues = [
            'title' => $values['title'],
            'summary' => $summary,
            'body' => $values['body'],
            'published_date' => $publishedDate,
            'category' => $values['category'],
            'image' => $imagePath,
            'alt_text' => $values['alt_text'] === '' ? null : $values['alt_text'],
        ];

        if (saveAdminNews($conn, $newsId, $newsValues)) {
            header('Location: news.php?saved=1');
            exit;
        }

        $error = 'ዜናውን ማስቀመጥ አልተቻለም።';
    }
}

$isEditing = $news !== null;
$currentEthiopianYear = preg_match('/, (\d+)$/', $defaultEthiopianDate, $yearMatch) ? (int) $yearMatch[1] : 2019;
$selectedEthiopianYear = (int) $ethiopianDate['year'];
$firstEthiopianYear = 2019;
$lastEthiopianYear = max($currentEthiopianYear + 10, $selectedEthiopianYear);
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEditing ? 'ዜና አስተካክል' : 'አዲስ ዜና' ?> | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-news-form.css">
    <script src="../assets/js/admin.js" defer></script>
</head>
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-sidebar-scrim" data-admin-close hidden></div>
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <div class="admin-main">
            <main class="admin-content">
                <button class="admin-menu-button admin-page-menu" type="button" data-admin-menu>
                    <span></span><span></span><span></span>
                </button>
                <div class="admin-news-form-heading">
                    <div>
                        <h1><?= $isEditing ? 'ዜና አስተካክል' : 'አዲስ ዜና ጨምር' ?></h1>
                        <p><?= $isEditing ? htmlspecialchars($news['title']) : 'የዜናውን መረጃ ይሙሉ።' ?></p>
                    </div>
                    <a href="news.php"><?= getIcon('arrow-left') ?><span>ወደ ዜና ተመለስ</span></a>
                </div>

                <?php if ($error !== ''): ?>
                    <p class="admin-news-form-error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <form class="admin-news-form" method="post" enctype="multipart/form-data">
                    <div class="admin-news-form-main">
                        <label class="admin-news-field">
                            <span>ርዕስ</span>
                            <input type="text" name="title" maxlength="255" required value="<?= htmlspecialchars($values['title']) ?>" placeholder="የዜናው ርዕስ">
                        </label>
                        <label class="admin-news-field">
                            <span>ይዘት</span>
                            <small>አንቀጾችን በባዶ መስመር ይለዩ። መጀመሪያው አንቀጽ የዜና ማጠቃለያ ይሆናል።</small>
                            <textarea name="body" rows="14" required placeholder="የዜናውን ሙሉ ጽሑፍ እዚህ ይጻፉ..."><?= htmlspecialchars($values['body']) ?></textarea>
                        </label>
                    </div>

                    <div class="admin-news-form-side">
                        <fieldset class="admin-news-field admin-news-date-field">
                            <legend>የሚታተምበት ቀን (ኢትዮጵያ)</legend>
                            <div class="admin-news-date-selects">
                                <select name="ethiopian_day">
                                    <option value="">ቀን</option>
                                    <?php for ($day = 1; $day <= 30; $day++): ?>
                                        <option value="<?= $day ?>"<?= $ethiopianDate['day'] === (string) $day ? ' selected' : '' ?>><?= $day ?></option>
                                    <?php endfor; ?>
                                </select>
                                <select name="ethiopian_month">
                                    <option value="">ወር</option>
                                    <?php foreach ($ethiopianMonths as $monthIndex => $monthName): ?>
                                        <option value="<?= $monthIndex + 1 ?>"<?= $ethiopianDate['month'] === (string) ($monthIndex + 1) ? ' selected' : '' ?>><?= htmlspecialchars($monthName) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select name="ethiopian_year">
                                    <option value="">ዓመት</option>
                                    <?php for ($year = $firstEthiopianYear; $year <= $lastEthiopianYear; $year++): ?>
                                        <option value="<?= $year ?>"<?= $ethiopianDate['year'] === (string) $year ? ' selected' : '' ?>><?= $year ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </fieldset>

                        <label class="admin-news-field">
                            <span>ምድብ</span>
                            <select name="category">
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= htmlspecialchars($category) ?>"<?= $values['category'] === $category ? ' selected' : '' ?>><?= htmlspecialchars($category) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label class="admin-news-field">
                            <span>የዜና ምስል</span>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                            <small>JPG፣ PNG ወይም WEBP፤ እስከ 5 MB</small>
                        </label>
                        <?php if (!empty($news['image'])): ?>
                            <img class="admin-news-form-preview" src="../<?= htmlspecialchars(ltrim($news['image'], '/')) ?>">
                        <?php endif; ?>

                        <label class="admin-news-field">
                            <span>የምስል መግለጫ</span>
                            <input type="text" name="alt_text" maxlength="255" value="<?= htmlspecialchars($values['alt_text']) ?>" placeholder="አማራጭ">
                        </label>

                        <div class="admin-news-form-actions">
                            <a href="news.php">ሰርዝ</a>
                            <button type="submit"><?= getIcon('save') ?><span><?= $isEditing ? 'ለውጦችን አስቀምጥ' : 'አትም' ?></span></button>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>
</body>
</html>
