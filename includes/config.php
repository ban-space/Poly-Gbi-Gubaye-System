<?php
/**
 * የፖሊ ግቢ ጉባኤ አስተዳደር ሥርዓት - የማዋቀሪያ ፋይል (Configuration File)
 * PolyCampus Gibi Gubaye - Ethiopian Orthodox Campus Fellowship Management System
 * 
 * ይህ ፋይል የድረ-ገጹን መሠረታዊ መረጃዎች፣ የዩአርኤል (BASE_URL) አድራሻ፣
 * የሁኔታ (Status) ቋሚዎች፣ የቀለማት ቅንብሮች እና የፋይል መገኛ መንገዶችን ይዟል።
 */

// የፊደላት ቁምፊ ኮድ እና የሰዓት ቀጠና ማስተካከያ (UTF-8 Encoding & Timezone)
mb_internal_encoding('UTF-8');
date_default_timezone_set('Africa/Addis_Ababa');

// ----------------------------------------------------------------------------
// 1. የድረ-ገጽ መሠረታዊ መረጃዎች (Site Information)
// ----------------------------------------------------------------------------
define('SITE_NAME', 'ፖሊ ግቢ ጉባኤ');
define('SITE_FULL_NAME', 'ፖሊ ካምፓስ ግቢ ጉባኤ');
define('SITE_SUBTITLE', 'ኢ.ኦ.ተ.ቤ.ክ · ፖሊ ካምፓስ');
define('SITE_SLOGAN', '“ወንድሞች በአንድነት ቢኖሩ እነሆ መልካም ነው፤ እነሆም ያማረ ነው።” (መዝሙረ ዳዊት 133፥1)');

// ----------------------------------------------------------------------------
// 2. ራስ-ሰር BASE_URL ፈላጊ (Auto-detect BASE_URL)
// ----------------------------------------------------------------------------
if (!defined('BASE_URL')) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $protocol = $isHttps ? 'https://' : 'http://';

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // የፕሮጀክቱ ሥር ማውጫ ከ Document Root አንጻር ያለውን መንገድ ማስላት
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
    $projectRoot = str_replace('\\', '/', dirname(__DIR__));

    $subDir = '';
    if (!empty($docRoot) && strpos($projectRoot, $docRoot) === 0) {
        $subDir = substr($projectRoot, strlen($docRoot));
    } else {
        // መደበኛ የ PHP አቃፊ አፈላለግ (Fallback for local servers)
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        if (strpos($scriptDir, '/includes') !== false) {
            $scriptDir = dirname($scriptDir);
        }
        $subDir = $scriptDir;
    }

    $subDir = rtrim(str_replace('\\', '/', $subDir), '/');
    define('BASE_URL', $protocol . $host . $subDir);
}

// ----------------------------------------------------------------------------
// 3. የሁኔታ ቋሚዎች (Status Constants)
// ----------------------------------------------------------------------------
define('STATUS_OPEN', 'open');         // ምዝገባ ክፍት
define('STATUS_SOON', 'soon');         // በቅርብ ይጀምራል
define('STATUS_ONGOING', 'ongoing');   // በመካሄድ ላይ
define('STATUS_CLOSED', 'closed');     // ምዝገባ ተዘግቷል

// የሁኔታ አማርኛ መጠሪያዎች (Status Amharic Labels)
const STATUS_LABELS = [
    STATUS_OPEN    => 'ምዝገባ ክፍት',
    STATUS_SOON    => 'በቅርብ ይጀምራል',
    STATUS_ONGOING => 'በመካሄድ ላይ',
    STATUS_CLOSED  => 'ምዝገባ ተዘግቷል',
];

// የሁኔታ ቀለማት (Status Color Codes Matching Prototype)
const STATUS_COLORS = [
    STATUS_OPEN    => '#2e7d32', // አረንጓዴ (Green - Open)
    STATUS_SOON    => '#f9a825', // ቢጫ/አምበር (Amber - Soon)
    STATUS_ONGOING => '#1565c0', // ሰማያዊ (Blue - Ongoing)
    STATUS_CLOSED  => '#c62828', // ቀይ (Red - Closed)
];

// ----------------------------------------------------------------------------
// 4. የተጠቃሚ ሚናዎች (User Roles)
// ----------------------------------------------------------------------------
define('ROLE_STUDENT', 'student');  // ተማሪ
define('ROLE_LEADER', 'leader');    // የቤተሰብ መሪ
define('ROLE_ADMIN', 'admin');      // አስተዳዳሪ

const ROLE_LABELS = [
    ROLE_STUDENT => 'ተማሪ',
    ROLE_LEADER  => 'የቤተሰብ መሪ',
    ROLE_ADMIN   => 'አስተዳዳሪ',
];

// ----------------------------------------------------------------------------
// 5. የቀለማት መለያዎች (Theme Brand Colors)
// ----------------------------------------------------------------------------
// Deep Blue (#1A237E) + Gold (#C9A227) + Cream (#FFF8E7)
const THEME_COLORS = [
    'royal_950'  => '#0b0f3d',
    'royal_900'  => '#121863',
    'royal_800'  => '#1a237e', // ዋና የባሕር ሰማያዊ (Primary Deep Blue)
    'royal_700'  => '#283593',
    'royal_600'  => '#3949ab',
    'royal_100'  => '#e8eaf6',
    'royal_50'   => '#f3f4fb',
    'gold_700'   => '#9a7414',
    'gold_600'   => '#b8901a',
    'gold_500'   => '#c9a227', // ወርቃማ (Brand Gold)
    'gold_400'   => '#d4b04a',
    'gold_200'   => '#efdfa8',
    'gold_100'   => '#f8efd2',
    'cream'      => '#fff8e7', // ክሬም የጀርባ ቀለም (Cream Background)
    'cream_dark' => '#f6ecd2',
    'ink'        => '#1e1e1e', // ጥቁር ጽሑፍ (Ink Black)
];

// ----------------------------------------------------------------------------
// 6. የፋይልና አቃፊ መገኛ መንገዶች (Path Constants)
// ----------------------------------------------------------------------------
define('ROOT_PATH', dirname(__DIR__));
define('INCLUDES_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'includes');
define('ASSETS_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'assets');
define('DATA_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'data');

// የድረ-ገጽ ሀብቶች አድራሻዎች (Asset URLs for browser links)
define('ASSETS_URL', BASE_URL . '/assets');
define('CSS_URL', ASSETS_URL . '/css');
define('JS_URL', ASSETS_URL . '/js');
define('IMAGES_URL', ASSETS_URL . '/images');
