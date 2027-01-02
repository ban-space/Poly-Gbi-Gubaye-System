<?php

$maleNames = [
    ['አቤል', 'Abel'], ['ዮናስ', 'Yonas'], ['ሚኪያስ', 'Mikias'], ['ናትናኤል', 'Natnael'],
    ['ኤርሚያስ', 'Ermias'], ['ዳዊት', 'Dawit'], ['ሳሙኤል', 'Samuel'], ['ብሩክ', 'Biruk'],
    ['ቢኒያም', 'Biniyam'], ['ዮሴፍ', 'Yosef'], ['ኪሩቤል', 'Kirubel'], ['ሄኖክ', 'Henok'],
    ['ፍቅረ ማርያም', 'Fikremariam'], ['አማኑኤል', 'Amanuel'], ['ይስሐቅ', 'Yishak'], ['ቃለ አብ', 'Kalab'],
    ['ገብረ ሥላሴ', 'Gebresilassie'], ['ሰሎሞን', 'Solomon'],
];
$femaleNames = [
    ['ሜሮን', 'Meron'], ['ቤተልሔም', 'Betelhem'], ['ሩት', 'Ruth'], ['ሔራን', 'Heran'],
    ['ማህሌት', 'Mahlet'], ['ትዕግሥት', 'Tigist'], ['ሊድያ', 'Lydia'], ['ፀጋ', 'Tsega'],
    ['ብሌን', 'Bilen'], ['ኤደን', 'Eden'], ['ሣራ', 'Sara'], ['ቅድስት', 'Kidist'],
    ['ፋሲካ', 'Fasika'], ['ሐና', 'Hana'], ['ምሕረት', 'Mihret'], ['ሰላማዊት', 'Selamawit'],
    ['ዮርዳኖስ', 'Yordanos'], ['ኪዳነ ምሕረት', 'Kidanemihret'],
];
$lastNames = [
    'ተስፋዬ', 'ገብረ ሚካኤል', 'ወልደ ማርያም', 'አለሙ', 'በቀለ', 'ታደሰ', 'ኃይሉ', 'ደስታ',
    'መኮንን', 'ጌታቸው', 'ሙሉጌታ', 'አበበ', 'ከበደ', 'ተሾመ', 'ብርሃኑ', 'ሽፈራው',
];
$departments = [
    'ሶፍትዌር ምህንድስና', 'ኤሌክትሪካል ምህንድስና', 'ሲቪል ምህንድስና', 'ሜካኒካል ምህንድስና',
    'ኮምፒውተር ሳይንስ', 'ኬሚካል ምህንድስና', 'አርክቴክቸር', 'የውሃ ሀብት ምህንድስና',
];
$families = require __DIR__ . '/families.php';
$users = [[
    'full_name' => 'Admin',
    'phone' => '0927789173',
    'password' => 'admin@123',
    'gender' => 'male',
    'role' => 'admin',
    'family' => null,
    'family_role' => null,
    'photo' => null,
]];
$phoneSequence = 1;

foreach ($families as $index => $family) {
    $familyNumber = $index + 1;
    $lastName = $lastNames[$index % count($lastNames)];
    $male = $maleNames[$index % count($maleNames)];
    $female = $femaleNames[$index % count($femaleNames)];
    $portraitPair = ($index % 2) + 1;

    $users[] = [
        'full_name' => $male[0] . ' ' . $lastName,
        'phone' => sprintf('09%08d', $phoneSequence++),
        'password' => $male[1] . $familyNumber . '@1234',
        'gender' => 'male',
        'role' => 'leader',
        'family' => $family['id'],
        'family_role' => 'father',
        'photo' => 'uploads/users/seed-leader-man-' . $portraitPair . '.jpg',
    ];
    $users[] = [
        'full_name' => $female[0] . ' ' . $lastName,
        'phone' => sprintf('09%08d', $phoneSequence++),
        'password' => $female[1] . $familyNumber . '@1234',
        'gender' => 'female',
        'role' => 'leader',
        'family' => $family['id'],
        'family_role' => 'mother',
        'photo' => 'uploads/users/seed-leader-woman-' . $portraitPair . '.jpg',
    ];

    $student = $family['id'] === 'melaekt-2'
        ? ['ሜሮን', 'Meron', 'ተስፋዬ', 'female']
        : [
            ...($index % 2 ? $female : $male),
            $lastNames[($index + 3) % count($lastNames)],
            $index % 2 ? 'female' : 'male',
        ];
    $users[] = [
        'full_name' => $student[0] . ' ' . $student[2],
        'phone' => sprintf('09%08d', $phoneSequence++),
        'password' => $student[1] . $familyNumber . '@1234',
        'gender' => $student[3],
        'role' => 'student',
        'family' => $family['id'],
        'family_role' => null,
        'department' => $departments[$index % count($departments)],
        'academic_year' => (($index % 5) + 1) . 'ኛ',
        'photo' => null,
    ];
}

return $users;
