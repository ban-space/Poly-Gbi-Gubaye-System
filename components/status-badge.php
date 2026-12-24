<?php
// The page or card supplies $status ('open' | 'soon' | 'ongoing' | 'closed').
// Optional: $statusClass (extra class, e.g. 'course-status--inline').
$statusLabels = [
    'open' => 'ምዝገባ ክፍት',
    'soon' => 'በቅርብ ይጀምራል',
    'ongoing' => 'በመካሄድ ላይ',
    'closed' => 'ምዝገባ ተዘግቷል',
];
$safeStatus = isset($statusLabels[$status]) ? $status : 'soon';
$extraClass = $statusClass ?? '';
?>
<span class="course-status course-status--<?= htmlspecialchars($safeStatus) ?><?= $extraClass ? ' ' . htmlspecialchars($extraClass) : '' ?>">
    <i></i><?= htmlspecialchars($statusLabels[$safeStatus]) ?>
</span>
