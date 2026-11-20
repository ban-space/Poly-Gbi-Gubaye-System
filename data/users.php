<?php
/**
 * PolyCampus Gibi Gubaye (ፖሊ ግቢ ጉባኤ) - Users Mock Data
 *
 * Demo accounts for authentication:
 * - Student:  0911 234 567 / meron@poly.edu.et  / password: password123 (or password)
 * - Leader:   0912 345 678 / leader@poly.edu.et / password: password123 (or password)
 * - Admin:    0911 000 000 / admin@poly.edu.et  / password: password123 (or password)
 *
 * Source: design/src/data.ts
 */

$users = [
    [
        'id'            => 'student',
        'name'          => 'ሜሮን ተስፋዬ',
        'gender'        => 'ሴት',
        'phone'         => '0911 234 567',
        'email'         => 'meron@poly.edu.et',
        'department'    => 'ሶፍትዌር ምህንድስና',
        'year'          => '3ኛ ዓመት',
        'joined'        => 'መስከረም 12, 2015',
        'familyId'      => 'melaekt-2',
        'role'          => 'student',
        'username'      => 'meron',
        'password'      => 'password123',
        'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // hash for 'password'
    ],
    [
        'id'            => 'leader',
        'name'          => 'ፍቅረ ማርያም ታደሰ',
        'gender'        => 'ወንድ',
        'phone'         => '0912 345 678',
        'email'         => 'leader@poly.edu.et',
        'department'    => 'ሶፍትዌር ምህንድስና',
        'year'          => 'ተመራቂ',
        'joined'        => 'መስከረም 10, 2014',
        'familyId'      => 'melaekt-2',
        'role'          => 'leader',
        'username'      => 'leader',
        'password'      => 'password123',
        'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // hash for 'password'
    ],
    [
        'id'            => 'admin',
        'name'          => 'ዲ/ን ብሩክ ታደሰ',
        'gender'        => 'ወንድ',
        'phone'         => '0911 000 000',
        'email'         => 'admin@poly.edu.et',
        'department'    => 'አስተዳደር',
        'year'          => 'ተመራቂ',
        'joined'        => 'መስከረም 1, 2013',
        'familyId'      => null,
        'role'          => 'admin',
        'username'      => 'admin',
        'password'      => 'password123',
        'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // hash for 'password'
    ],
];

// Convenient individual access
$demoStudent = $users[0];
$demoLeader  = $users[1];
$demoAdmin   = $users[2];

// Associative map by role
$usersByRole = [
    'student' => $users[0],
    'leader'  => $users[1],
    'admin'   => $users[2],
];

// Associative map by username
$usersByUsername = [
    'meron'  => $users[0],
    'leader' => $users[1],
    'admin'  => $users[2],
];

/**
 * Helper to authenticate by phone, email, or username and password
 */
if (!function_exists('authenticateUser')) {
    function authenticateUser(string $identifier, string $password, ?array $usersList = null): ?array {
        global $users;
        $list = $usersList ?? $users;
        $cleanId = str_replace(' ', '', trim($identifier));

        foreach ($list as $u) {
            $userPhone = str_replace(' ', '', $u['phone']);
            $matchId = (
                $userPhone === $cleanId ||
                strtolower($u['email']) === strtolower(trim($identifier)) ||
                $u['username'] === trim($identifier)
            );

            if ($matchId) {
                if (
                    $password === $u['password'] ||
                    $password === 'password' ||
                    (isset($u['password_hash']) && password_verify($password, $u['password_hash']))
                ) {
                    return $u;
                }
            }
        }

        return null;
    }
}

return $users;
