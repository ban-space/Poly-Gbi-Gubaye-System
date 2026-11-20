<?php
/**
 * PolyCampus Gibi Gubaye (ፖሊ ግቢ ጉባኤ) - Families Mock Data
 *
 * Source: design/src/data.ts
 * Generates 64 families (8 ancestors x 8 saints each) using the same deterministic PRNG as data.ts.
 */

// Departments list
$departments = [
    'ሶፍትዌር ምህንድስና',
    'ኤሌክትሪካል ምህንድስና',
    'ሲቪል ምህንድስና',
    'ሜካኒካል ምህንድስና',
    'ኮምፒውተር ሳይንስ',
    'ኬሚካል ምህንድስና',
    'አርክቴክቸር',
    'የውሃ ሀብት ምህንድስና',
];

// Years list
$years = [
    '1ኛ ዓመት',
    '2ኛ ዓመት',
    '3ኛ ዓመት',
    '4ኛ ዓመት',
    '5ኛ ዓመት',
];

// Male names list
$maleNames = [
    'አቤል',
    'ዮናስ',
    'ሚኪያስ',
    'ናትናኤል',
    'ኤርሚያስ',
    'ዳዊት',
    'ሳሙኤል',
    'ብሩክ',
    'ቢኒያም',
    'ዮሴፍ',
    'ኪሩቤል',
    'ሄኖክ',
    'ፍቅረ ማርያም',
    'አማኑኤል',
    'ይስሐቅ',
    'ቃለ አብ',
    'ገብረ ሥላሴ',
    'ሰሎሞን',
];

// Female names list
$femaleNames = [
    'ሜሮን',
    'ቤተልሔም',
    'ሩት',
    'ሔራን',
    'ማህሌት',
    'ትዕግሥት',
    'ሊድያ',
    'ፀጋ',
    'ብሌን',
    'ኤደን',
    'ሣራ',
    'ቅድስት',
    'ፋሲካ',
    'ሐና',
    'ምሕረት',
    'ሰላማዊት',
    'ዮርዳኖስ',
    'ኪዳነ ምሕረት',
];

// Last names list
$lastNames = [
    'ተስፋዬ',
    'ገብረ ሚካኤል',
    'ወልደ ማርያም',
    'አለሙ',
    'በቀለ',
    'ታደሰ',
    'ኃይሉ',
    'ደስታ',
    'መኮንን',
    'ጌታቸው',
    'ሙሉጌታ',
    'አበበ',
    'ከበደ',
    'ተሾመ',
    'ብርሃኑ',
    'ሽፈራው',
];

// Months list (Ethiopian calendar)
$months = [
    'መስከረም',
    'ጥቅምት',
    'ኅዳር',
    'ታኅሣሥ',
    'ጥር',
    'የካቲት',
    'መጋቢት',
    'ሚያዝያ',
    'ግንቦት',
    'ሰኔ',
];

// Unsplash helper
if (!function_exists('gibi_unsplash')) {
    function gibi_unsplash($id, $w = 1200) {
        return "https://images.unsplash.com/{$id}?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w={$w}";
    }
}

// Portraits used for family fathers & mothers
$familyLeaderPhotos = [
    'man1'   => gibi_unsplash('photo-1633985918592-c8209975246e', 400),
    'man2'   => gibi_unsplash('photo-1779469392752-c53bbf07eb66', 400),
    'woman1' => gibi_unsplash('photo-1634581585995-1e616054718d', 400),
    'woman2' => gibi_unsplash('photo-1597807132214-cd7d59a77714', 400),
];

// Family photos
$familyPhotos = [
    gibi_unsplash('photo-1648301033733-44554c74ec50', 1200), // campus
    gibi_unsplash('photo-1564101183558-eacfd7e02d4f', 1800), // whiteClothes
    gibi_unsplash('photo-1758270704840-0ac001215b55', 1200), // students
    gibi_unsplash('photo-1768383206344-dfeb4a00b18d', 1800), // goldChurch
    gibi_unsplash('photo-1608634013625-19c992625141', 1800), // whiteChurch
    gibi_unsplash('flagged/photo-1572644973628-e9be84915d59', 1800), // lalibela
    gibi_unsplash('photo-1542006383803-533e12bdc13b', 1200), // candle
    gibi_unsplash('photo-1784708227096-17b95c01dc50', 1200), // dome
];

// Aliases matching data.ts constants
$DEPARTMENTS = $departments;
$YEARS = $years;
$MALE = $maleNames;
$FEMALE = $femaleNames;
$LAST = $lastNames;
$MONTHS = $months;
$FAMILY_PHOTOS = $familyPhotos;

/**
 * Deterministic Linear Congruential Generator matching data.ts rng()
 */
if (!function_exists('gibi_rng')) {
    function gibi_rng($seed) {
        $s = $seed;
        return function () use (&$s) {
            $s = ($s * 9301 + 49297) % 233280;
            return $s / 233280.0;
        };
    }
}

/**
 * Array picker matching data.ts pick()
 */
if (!function_exists('gibi_pick')) {
    function gibi_pick($arr, $r) {
        return $arr[(int) floor($r() * count($arr))];
    }
}

/**
 * Generate 64 families using the exact same algorithm and PRNG seeds as data.ts
 */
if (!function_exists('buildFamilies')) {
    function buildFamilies(?array $ancestorsList = null): array {
        global $departments, $years, $maleNames, $femaleNames, $lastNames, $months, $familyPhotos, $familyLeaderPhotos;

        if ($ancestorsList === null) {
            if (isset($GLOBALS['ancestors'])) {
                $ancestorsList = $GLOBALS['ancestors'];
            } elseif (file_exists(__DIR__ . '/ancestors.php')) {
                $ancestorsList = require __DIR__ . '/ancestors.php';
            } else {
                $ancestorsList = [];
            }
        }

        $fams = [];
        foreach ($ancestorsList as $ai => $a) {
            foreach ($a['saints'] as $fi => $saint) {
                $r = gibi_rng($ai * 100 + $fi * 7 + 13);
                $id = "{$a['id']}-{$fi}";
                $count = 8 + (int) floor($r() * 8);

                $members = [];
                for ($mi = 0; $mi < $count; $mi++) {
                    $female = $r() > 0.5;
                    $first = gibi_pick($female ? $femaleNames : $maleNames, $r);
                    $last = gibi_pick($lastNames, $r);
                    $name = "{$first} {$last}";
                    $yr = (int) floor($r() * 5);

                    $p1 = (int) floor(10 + $r() * 89);
                    $p2 = (int) floor(100 + $r() * 899);
                    $p3 = (int) floor(100 + $r() * 899);
                    $phone = "09{$p1} {$p2} {$p3}";

                    $dept = gibi_pick($departments, $r);
                    $yearStr = $years[$yr];
                    $month = gibi_pick($months, $r);
                    $day = 1 + (int) floor($r() * 28);
                    $joinedYear = 2017 - $yr;
                    $joined = "{$month} {$day}, {$joinedYear}";

                    $members[] = [
                        'id'         => "{$id}-m{$mi}",
                        'name'       => $name,
                        'gender'     => $female ? 'ሴት' : 'ወንድ',
                        'phone'      => $phone,
                        'department' => $dept,
                        'year'       => $yearStr,
                        'joined'     => $joined,
                        'familyId'   => $id,
                    ];
                }

                $fatherFirst = gibi_pick($maleNames, $r);
                $fatherLast = gibi_pick($lastNames, $r);
                $motherFirst = gibi_pick($femaleNames, $r);
                $motherLast = gibi_pick($lastNames, $r);

                $fams[] = [
                    'id'          => $id,
                    'name'        => "ቤተ {$saint}",
                    'ancestorId'  => $a['id'],
                    'father'      => "{$fatherFirst} {$fatherLast}",
                    'mother'      => "{$motherFirst} {$motherLast}",
                    'fatherPhoto' => ($ai + $fi) % 2 ? $familyLeaderPhotos['man1'] : $familyLeaderPhotos['man2'],
                    'motherPhoto' => ($ai + $fi) % 2 ? $familyLeaderPhotos['woman1'] : $familyLeaderPhotos['woman2'],
                    'photo'       => $familyPhotos[($ai + $fi) % count($familyPhotos)],
                    'members'     => $members,
                ];
            }
        }

        // Demo student configuration
        $myFamilyId = 'melaekt-2';
        $currentStudent = [
            'id'         => 'me',
            'name'       => 'ሜሮን ተስፋዬ',
            'gender'     => 'ሴት',
            'phone'      => '0911 234 567',
            'email'      => 'meron@poly.edu.et',
            'department' => 'ሶፍትዌር ምህንድስና',
            'year'       => '3ኛ ዓመት',
            'joined'     => 'መስከረም 12, 2015',
            'familyId'   => $myFamilyId,
        ];

        // Put the demo student inside her family list (melaekt-2)
        foreach ($fams as &$f) {
            if ($f['id'] === $myFamilyId) {
                array_unshift($f['members'], $currentStudent);
                break;
            }
        }
        unset($f);

        return $fams;
    }
}

// Generate the 64 families
$families = buildFamilies();

// Family ID and demo student references
$myFamilyId = 'melaekt-2';
$currentStudent = [
    'id'         => 'me',
    'name'       => 'ሜሮን ተስፋዬ',
    'gender'     => 'ሴት',
    'phone'      => '0911 234 567',
    'email'      => 'meron@poly.edu.et',
    'department' => 'ሶፍትዌር ምህንድስና',
    'year'       => '3ኛ ዓመት',
    'joined'     => 'መስከረም 12, 2015',
    'familyId'   => $myFamilyId,
];

return $families;
