<?php
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/../database/course-data.php';
require_once __DIR__ . '/../database/admin-data.php';
require_once __DIR__ . '/../utils/icons.php';
require_once __DIR__ . '/../utils/ethiopian-date.php';

$activeAdminPage = 'courses';
$courseId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$course = $courseId > 0 ? getCourseById($conn, $courseId) : null;

if ($courseId > 0 && !$course) {
    http_response_code(404);
    exit('Course not found.');
}

$values = [
    'title' => $course['title'] ?? '',
    'description' => !empty($course['long_description']) ? $course['long_description'] : ($course['description'] ?? ''),
    'start_date' => $course['start_date'] ?? '',
    'duration' => $course['duration'] ?? '',
    'schedule' => $course['schedule'] ?? '',
    'capacity' => $course['capacity'] ?? '',
    'instructor' => $course['instructor'] ?? '',
    'status' => $course['status'] ?? 'open',
];
$ethiopianMonths = ['መስከረም', 'ጥቅምት', 'ኅዳር', 'ታኅሣሥ', 'ጥር', 'የካቲት', 'መጋቢት', 'ሚያዝያ', 'ግንቦት', 'ሰኔ', 'ሐምሌ', 'ነሐሴ', 'ጳጉሜ'];
$ethiopianDate = ['year' => '', 'month' => '', 'day' => ''];
if (!empty($values['start_date'])) {
    $formattedDate = formatEthiopianDate($values['start_date']);
    if (preg_match('/^(.+) (\d+), (\d+)$/u', $formattedDate, $dateParts)) {
        $monthNumber = array_search($dateParts[1], $ethiopianMonths, true);
        if ($monthNumber !== false) {
            $ethiopianDate = [
                'year' => $dateParts[3],
                'month' => (string) ($monthNumber + 1),
                'day' => $dateParts[2],
            ];
        }
    }
}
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

    $validStatuses = ['open', 'soon', 'ongoing', 'closed'];
    $minimumCapacity = max(1, (int) ($course['enrolled_count'] ?? 0));
    $capacity = filter_var($values['capacity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => $minimumCapacity]]);
    if ($values['title'] === '' || mb_strlen($values['title'], 'UTF-8') > 255) {
        $error = 'የኮርሱን ርዕስ በትክክል ያስገቡ።';
    } elseif ($values['description'] === '') {
        $error = 'የኮርሱን መግለጫ ያስገቡ።';
    } elseif ($capacity === false) {
        $error = 'የተማሪ ብዛት ከተመዘገቡት ተማሪዎች ያነሰ መሆን የለበትም።';
    } elseif (!in_array($values['status'], $validStatuses, true)) {
        $error = 'የኮርሱን ሁኔታ ይምረጡ።';
    }

    $startDate = null;
    $dateSelected = count(array_filter($ethiopianDate, static fn($part) => $part !== '')) > 0;
    if ($error === '' && $dateSelected) {
        if (in_array('', $ethiopianDate, true)) {
            $error = 'የኢትዮጵያን ዓመት፣ ወር እና ቀን ሙሉ ይምረጡ።';
        } else {
            try {
                $startDate = toGregorianDate((int) $ethiopianDate['year'], (int) $ethiopianDate['month'], (int) $ethiopianDate['day']);
            } catch (InvalidArgumentException $exception) {
                $error = 'የኢትዮጵያ ቀኑ ትክክል አይደለም።';
            }
        }
    }

    $imagePath = $course['image'] ?? null;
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
        $uploadDirectory = __DIR__ . '/../uploads/courses';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true)) {
            $error = 'የምስል ማስቀመጫ ቦታ መፍጠር አልተቻለም።';
        } elseif (!is_writable($uploadDirectory)) {
            $error = 'የምስል ማስቀመጫ ቦታ ሊጻፍበት አይችልም።';
        } else {
            $imageName = bin2hex(random_bytes(16)) . '.' . $imageTypes[$mimeType];
            if (move_uploaded_file($imageFile['tmp_name'], $uploadDirectory . '/' . $imageName)) {
                $imagePath = 'uploads/courses/' . $imageName;
            } else {
                $error = 'ምስሉን ማስቀመጥ አልተቻለም።';
            }
        }
    }

    if ($error === '') {
        $summary = mb_substr($values['description'], 0, 500, 'UTF-8');
        $duration = $values['duration'] === '' ? null : $values['duration'];
        $schedule = $values['schedule'] === '' ? null : $values['schedule'];
        $instructor = $values['instructor'] === '' ? null : $values['instructor'];

        $courseValues = [
            'title' => $values['title'],
            'description' => $summary,
            'long_description' => $values['description'],
            'status' => $values['status'],
            'duration' => $duration,
            'schedule' => $schedule,
            'instructor' => $instructor,
            'capacity' => $capacity,
            'start_date' => $startDate,
            'image' => $imagePath,
        ];

        if (saveAdminCourse($conn, $courseId, $courseValues)) {
            header('Location: courses.php?saved=1');
            exit;
        }

        $error = 'ኮርሱን ማስቀመጥ አልተቻለም።';
    }
}

$isEditing = $course !== null;
$statusLabels = [
    'open' => 'ምዝገባ ክፍት',
    'soon' => 'በቅርብ ይጀምራል',
    'ongoing' => 'በመካሄድ ላይ',
    'closed' => 'ምዝገባ ተዘግቷል',
];
$todayEthiopianDate = formatEthiopianDate(date('Y-m-d'));
$currentEthiopianYear = preg_match('/, (\d+)$/', $todayEthiopianDate, $yearMatch) ? (int) $yearMatch[1] : 2017;
$selectedEthiopianYear = $ethiopianDate['year'] === '' ? $currentEthiopianYear : (int) $ethiopianDate['year'];
$firstEthiopianYear = 2019;
$lastEthiopianYear = max($currentEthiopianYear + 10, $selectedEthiopianYear);
?>
<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEditing ? 'ኮርስ አስተካክል' : 'አዲስ ኮርስ' ?> | ፖሊ ግቢ ጉባኤ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/admin-course-form.css">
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
                <div class="admin-course-form-heading">
                    <div>
                        <h2><?= $isEditing ? 'የኮርስ መረጃ ያስተካክሉ' : 'የአዲሱን ኮርስ መረጃ ይሙሉ' ?></h2>
                        <p><?= $isEditing ? htmlspecialchars($course['title']) : 'ኮርሱን ወደ ዝርዝሩ ለመጨመር መረጃውን ያስገቡ።' ?></p>
                    </div>
                    <a class="admin-course-form-back" href="courses.php"><?= getIcon('arrow-left') ?><span>ወደ ኮርሶች ተመለስ</span></a>
                </div>

                <?php if ($error !== ''): ?>
                    <p class="admin-course-form-error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <form class="admin-course-form" method="post" enctype="multipart/form-data">
                    <div class="admin-course-form-main">
                        <label class="admin-course-field">
                            <span>የኮርሱ ርዕስ</span>
                            <input type="text" name="title" maxlength="255" required value="<?= htmlspecialchars($values['title']) ?>" placeholder="ለምሳሌ፦ የመጽሐፍ ቅዱስ ጥናት">
                        </label>

                        <label class="admin-course-field">
                            <span>መግለጫ</span>
                            <textarea name="description" rows="7" required placeholder="ስለ ኮርሱ ዝርዝር መግለጫ ይጻፉ..." ><?= htmlspecialchars($values['description']) ?></textarea>
                        </label>

                        <div class="admin-course-form-fields">
                            <fieldset class="admin-course-field admin-course-date-field">
                                <legend>የመጀመሪያ ቀን በኢትዮጵያ ዘመን</legend>
                                <div class="admin-course-date-selects">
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
                                <small>ቀኑን ሙሉ ባዶ ቢተዉት የመጀመሪያ ቀን አይመዘገብም።</small>
                            </fieldset>
                            <label class="admin-course-field">
                                <span>የቆይታ ጊዜ</span>
                                <input type="text" name="duration" value="<?= htmlspecialchars($values['duration']) ?>" placeholder="ለምሳሌ፦ 3 ወራት">
                            </label>
                            <label class="admin-course-field">
                                <span>መርሐ ግብር</span>
                                <input type="text" name="schedule" value="<?= htmlspecialchars($values['schedule']) ?>" placeholder="ለምሳሌ፦ ቅዳሜ እና እሁድ">
                            </label>
                            <label class="admin-course-field">
                                <span>የተማሪ ብዛት</span>
                                <input type="number" name="capacity" min="<?= max(1, (int) ($course['enrolled_count'] ?? 0)) ?>" required value="<?= htmlspecialchars((string) $values['capacity']) ?>" placeholder="ለምሳሌ፦ 60">
                            </label>
                            <label class="admin-course-field admin-course-field--wide">
                                <span>መምህር</span>
                                <input type="text" name="instructor" value="<?= htmlspecialchars($values['instructor']) ?>" placeholder="የመምህሩ ስም">
                            </label>
                        </div>
                    </div>

                    <div class="admin-course-form-side">
                        <label class="admin-course-field">
                            <span>ሁኔታ</span>
                            <select name="status">
                                <?php foreach ($statusLabels as $status => $label): ?>
                                    <option value="<?= htmlspecialchars($status) ?>"<?= $values['status'] === $status ? ' selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label class="admin-course-field">
                            <span>የኮርስ ምስል</span>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                            <small>JPG፣ PNG ወይም WEBP፤ እስከ 5 MB</small>
                        </label>
                        <?php if (!empty($course['image'])): ?>
                            <img class="admin-course-form-preview" src="../<?= htmlspecialchars(ltrim($course['image'], '/')) ?>">
                        <?php endif; ?>

                        <div class="admin-course-form-actions">
                            <a href="courses.php">ሰርዝ</a>
                            <button type="submit"><?= getIcon('save') ?><span><?= $isEditing ? 'ለውጦችን አስቀምጥ' : 'ኮርስ ፍጠር' ?></span></button>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>
</body>
</html>
