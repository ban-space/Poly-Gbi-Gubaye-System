<?php
/**
 * የፖሊ ግቢ ጉባኤ አስተዳደር ሥርዓት - የውሂብ ጎታ ግንኙነት (Database Connection Placeholder)
 * PolyCampus Gibi Gubaye - Database Connection Setup
 *
 * ማሳሰቢያ፦
 * በአሁኑ ወቅት ሥርዓቱ በናሙና መረጃ (Mock Data) ላይ ተመስርቶ የሚሰራ ነው።
 * ወደፊት ከ MySQL/MariaDB የውሂብ ጎታ ጋር በቀጥታ ሲገናኝ ከዚህ በታች ያለው
 * የ PDO ግንኙነት ኮድ አገልግሎት ላይ ይውላል።
 */

require_once __DIR__ . '/config.php';

// በአሁኑ ሰዓት Mock Data (ናሙና መረጃ) ጥቅም ላይ ስለዋለ የ PDO ግንኙነት ባዶ (null) ነው
$pdo = null;

/*
// ============================================================================
// ወደፊት ለሚዘጋጅ የ MySQL/MariaDB ውሂብ ጎታ ግንኙነት (Future PDO Integration Template)
// ============================================================================

$db_host = 'localhost';
$db_name = 'poly_gibi_gubaye';
$db_user = 'root';
$db_pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$db_host};dbname={$db_name};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

try {
    // ግንኙነቱን ለመክፈት ከታች ያለውን መስመር ከኮመንት ያውጡ፦
    // $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (\PDOException $e) {
    // የግንኙነት ስህተት ሲያጋጥም መዝግቦ ያቆያል
    error_log("የውሂብ ጎታ ግንኙነት ስህተት፦ " . $e->getMessage());
    // die("የውሂብ ጎታ ግንኙነት አልተሳካም። እባክዎ ጥቂት ቆይተው እንደገና ይሞክሩ።");
}
*/

/**
 * የውሂብ ጎታ ግንኙነት መኖሩን ያረጋግጣል
 *
 * @return bool በአሁኑ ወቅት Mock Data ጥቅም ላይ ስለዋለ false ይመልሳል
 */
function isDbConnected(): bool {
    global $pdo;
    return $pdo instanceof PDO;
}

/**
 * የውሂብ ጎታ ግንኙነት ዕቃን (PDO Instance) ይመልሳል
 *
 * @return PDO|null የውሂብ ጎታ ግንኙነት ወይም null
 */
function getDbConnection(): ?PDO {
    global $pdo;
    return $pdo;
}
