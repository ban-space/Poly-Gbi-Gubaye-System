<?php
// Format a Gregorian DATE or TIMESTAMP using the Ethiopian calendar.
function formatEthiopianDate($date)
{
    if (!$date) {
        return "";
    }

    $parts = explode("-", substr($date, 0, 10));
    if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
        return "";
    }

    [$year, $month, $day] = array_map("intval", $parts);
    $a = intdiv(14 - $month, 12);
    $y = $year + 4800 - $a;
    $m = $month + 12 * $a - 3;
    $julianDay = $day + intdiv(153 * $m + 2, 5) + 365 * $y
        + intdiv($y, 4) - intdiv($y, 100) + intdiv($y, 400) - 32045;

    $epoch = 1724221;
    $ethiopianYear = intdiv($julianDay - $epoch, 365) + 1;
    $yearStart = $epoch + 365 * ($ethiopianYear - 1) + intdiv($ethiopianYear, 4);
    while ($julianDay < $yearStart) {
        $ethiopianYear--;
        $yearStart = $epoch + 365 * ($ethiopianYear - 1) + intdiv($ethiopianYear, 4);
    }

    $dayOfYear = $julianDay - $yearStart;
    $months = ["መስከረም", "ጥቅምት", "ኅዳር", "ታኅሣሥ", "ጥር", "የካቲት",
        "መጋቢት", "ሚያዝያ", "ግንቦት", "ሰኔ", "ሐምሌ", "ነሐሴ", "ጳጉሜ"];

    return $months[intdiv($dayOfYear, 30)] . " " . ($dayOfYear % 30 + 1) . ", " . $ethiopianYear;
}

function toGregorianDate($year, $month, $day)
{
    if ($year < 1 || $month < 1 || $month > 13 || $day < 1) {
        throw new InvalidArgumentException("Invalid Ethiopian date.");
    }

    $yearStart = 1724221 + 365 * ($year - 1) + intdiv($year, 4);
    $nextYear = 1724221 + 365 * $year + intdiv($year + 1, 4);
    $daysInMonth = $month === 13 ? $nextYear - $yearStart - 360 : 30;
    if ($day > $daysInMonth) {
        throw new InvalidArgumentException("Invalid Ethiopian date.");
    }

    $julianDay = $yearStart + 30 * ($month - 1) + $day - 1;

    // Convert the Julian day number to a Gregorian date.
    $a = $julianDay + 32044;
    $b = intdiv(4 * $a + 3, 146097);
    $c = $a - intdiv(146097 * $b, 4);
    $d = intdiv(4 * $c + 3, 1461);
    $e = $c - intdiv(1461 * $d, 4);
    $m = intdiv(5 * $e + 2, 153);

    $gregorianDay = $e - intdiv(153 * $m + 2, 5) + 1;
    $gregorianMonth = $m + 3 - 12 * intdiv($m, 10);
    $gregorianYear = 100 * $b + $d - 4800 + intdiv($m, 10);

    return sprintf("%04d-%02d-%02d", $gregorianYear, $gregorianMonth, $gregorianDay);
}
