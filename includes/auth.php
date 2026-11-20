<?php
/**
 * የፖሊ ግቢ ጉባኤ አስተዳደር ሥርዓት - የተጠቃሚ ማረጋገጫና ፈቃድ (Authentication & Access Control)
 * PolyCampus Gibi Gubaye - Authentication & Authorization System
 *
 * ይህ ፋይል የክፍለ-ጊዜ (Session) ጅምርን፣ የተጠቃሚ መግቢያ ሁኔታን (isLoggedIn)፣
 * የተጠቃሚ መረጃንና ሚናዎችን (Roles) እንዲሁም ገጾችን የመጎብኘት ፈቃድ (Access Control) ያጠቃልላል።
 */

require_once __DIR__ . '/config.php';

// ----------------------------------------------------------------------------
// 1. የክፍለ-ጊዜ (Session) ጅምር Wrapper
// ----------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ነባሪ የናሙና ተማሪ መረጃ (Default Demo Student Data)
 * በዲዛይን ፕሮቶታይፑ (data.ts ውስጥ ያለው CURRENT_STUDENT) መሠረት
 */
const DEFAULT_MOCK_STUDENT = [
    'id'         => 'me',
    'name'       => 'ሜሮን ተስፋዬ',
    'gender'     => 'ሴት',
    'phone'      => '0911 234 567',
    'email'      => 'meron@poly.edu.et',
    'department' => 'ሶፍትዌር ምህንድስና',
    'year'       => '3ኛ ዓመት',
    'joined'     => 'መስከረም 12, 2015',
    'familyId'   => 'melaekt-2',
    'familyName' => 'ቤተ ቅዱስ ሩፋኤል',
    'role'       => ROLE_STUDENT, // 'student' | 'leader' | 'admin'
    'photo'      => null,
];

// ----------------------------------------------------------------------------
// 2. የተጠቃሚ ሁኔታ ተግባራት (User Status Functions)
// ----------------------------------------------------------------------------

/**
 * ተጠቃሚው ወደ ሥርዓቱ መግባቱን (Logged In መሆኑን) ያረጋግጣል
 *
 * @return bool ተጠቃሚው ከገባ true፤ ካልገባ false ይመልሳል
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user']) && is_array($_SESSION['user']);
}

/**
 * የአሁኑን የገባ ተጠቃሚ ሙሉ መረጃ ይመልሳል
 *
 * @return array|null የገባው ተጠቃሚ መረጃ ወይም ካልገባ null
 */
function getCurrentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

/**
 * የአሁኑን ተጠቃሚ ሚና ይመልሳል
 *
 * @return string|null 'student' | 'leader' | 'admin' ወይም ተጠቃሚው ካልገባ null
 */
function getUserRole(): ?string {
    $user = getCurrentUser();
    return $user['role'] ?? null;
}

/**
 * የተጠቃሚውን ሚና በአማርኛ መልእክት ይመልሳል
 *
 * @param string|null $role የተጠቃሚው ሚና ኮድ (student, leader, admin)
 * @return string አማርኛ ስያሜ ('ተማሪ', 'የቤተሰብ መሪ', 'አስተዳዳሪ')
 */
function getUserRoleLabel(?string $role = null): string {
    if ($role === null) {
        $role = getUserRole();
    }
    return ROLE_LABELS[$role] ?? 'እንግዳ';
}

// ----------------------------------------------------------------------------
// 3. የገጽ ፈቃድ ቁጥጥር ተግባራት (Access Control & Redirection)
// ----------------------------------------------------------------------------

/**
 * ተጠቃሚው መግባቱን ያረጋግጣል፤ ካልገባ ወደ መግቢያ ገጽ (login.php) ይመራል
 *
 * @param string|null $redirectUrl ካልገባ የሚሄድበት አድራሻ (ነባሪው: BASE_URL . '/login.php')
 * @return void
 */
function requireLogin(?string $redirectUrl = null): void {
    if (!isLoggedIn()) {
        $target = $redirectUrl ?? (BASE_URL . '/login.php');
        header('Location: ' . $target);
        exit;
    }
}

/**
 * ተጠቃሚው አስተዳዳሪ (Admin) መሆኑን ያረጋግጣል፤ ካልሆነ ይመራል
 *
 * @param string|null $redirectUrl ፈቃድ ከሌለው የሚሄድበት አድራሻ
 * @return void
 */
function requireAdmin(?string $redirectUrl = null): void {
    if (!isLoggedIn()) {
        $target = $redirectUrl ?? (BASE_URL . '/login.php');
        header('Location: ' . $target);
        exit;
    }

    if (getUserRole() !== ROLE_ADMIN) {
        // አስተዳዳሪ ካልሆነ ወደ መነሻ ገጽ ይመራል
        $target = $redirectUrl ?? (BASE_URL . '/index.php');
        header('Location: ' . $target);
        exit;
    }
}

/**
 * ተጠቃሚው የቤተሰብ መሪ (Leader) ወይም አስተዳዳሪ (Admin) መሆኑን ያረጋግጣል
 *
 * @param string|null $redirectUrl ፈቃድ ከሌለው የሚሄድበት አድራሻ
 * @return void
 */
function requireLeader(?string $redirectUrl = null): void {
    if (!isLoggedIn()) {
        $target = $redirectUrl ?? (BASE_URL . '/login.php');
        header('Location: ' . $target);
        exit;
    }

    $role = getUserRole();
    if ($role !== ROLE_LEADER && $role !== ROLE_ADMIN) {
        $target = $redirectUrl ?? (BASE_URL . '/index.php');
        header('Location: ' . $target);
        exit;
    }
}

// ----------------------------------------------------------------------------
// 4. የተጠቃሚ ክፍለ-ጊዜ ማስተዳደሪያ (Session & Mock User Helpers)
// ----------------------------------------------------------------------------

/**
 * ተጠቃሚን በክፍለ-ጊዜ (Session) ውስጥ ያስገባል
 *
 * @param array $userData የተጠቃሚው መረጃ
 * @return void
 */
function loginUser(array $userData): void {
    $_SESSION['user'] = $userData;
}

/**
 * ተጠቃሚውን ከክፍለ-ጊዜ ያስወጣል
 *
 * @return void
 */
function logoutUser(): void {
    $_SESSION['user'] = null;
    unset($_SESSION['user']);
}

/**
 * ለሙከራ የሚሆን ናሙና ተጠቃሚ በክፍለ-ጊዜ ውስጥ ማዘጋጃ (Mock User Setter)
 *
 * @param string $role 'student' | 'leader' | 'admin'
 * @return array የገባው የናሙና ተጠቃሚ መረጃ
 */
function setMockUser(string $role = ROLE_STUDENT): array {
    $user = DEFAULT_MOCK_STUDENT;
    $validRoles = [ROLE_STUDENT, ROLE_LEADER, ROLE_ADMIN];
    $user['role'] = in_array($role, $validRoles, true) ? $role : ROLE_STUDENT;

    if ($role === ROLE_LEADER) {
        $user['id'] = 'leader-1';
        $user['name'] = 'ዲ/ን ዳንኤል ክብረት';
        $user['gender'] = 'ወንድ';
        $user['email'] = 'daniel@poly.edu.et';
        $user['department'] = 'ኤሌክትሪካል ምህንድስና';
        $user['year'] = '4ኛ ዓመት';
    } elseif ($role === ROLE_ADMIN) {
        $user['id'] = 'admin-1';
        $user['name'] = 'አስተዳዳሪ ተጠቃሚ';
        $user['gender'] = 'ወንድ';
        $user['email'] = 'admin@poly.edu.et';
        $user['department'] = 'የግቢ ጉባኤ ሥራ አስፈጻሚ';
        $user['year'] = 'ተመራቂ';
    }

    loginUser($user);
    return $user;
}
