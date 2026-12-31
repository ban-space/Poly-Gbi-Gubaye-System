<?php
// The page supplies the student, their family, the base path, and the modal ID.
ob_start();
?>
<div class="leader-student-detail">
    <div class="leader-student-detail__profile">
        <?php if (!empty($member['photo'])): ?>
            <img src="<?= htmlspecialchars($basePath . $member['photo']) ?>">
        <?php else: ?>
            <span><?= htmlspecialchars(mb_substr($member['full_name'], 0, 1, 'UTF-8')) ?></span>
        <?php endif; ?>
        <div>
            <h4><?= htmlspecialchars($member['full_name']) ?></h4>
            <p><?= htmlspecialchars($member['department'] ?: 'ዲፓርትመንት አልተገለጸም') ?></p>
        </div>
    </div>
    <dl class="leader-student-detail__rows">
        <div><dt>ስልክ</dt><dd><?= htmlspecialchars($member['phone']) ?></dd></div>
        <?php if (!empty($member['email'])): ?>
            <div><dt>ኢሜይል</dt><dd><?= htmlspecialchars($member['email']) ?></dd></div>
        <?php endif; ?>
        <div><dt>ዓመት</dt><dd><?= htmlspecialchars($member['academic_year'] ?: '—') ?></dd></div>
        <div><dt>ጾታ</dt><dd><?= $member['gender'] === 'male' ? 'ወንድ' : 'ሴት' ?></dd></div>
        <div><dt>ቤተሰብ</dt><dd><?= htmlspecialchars($family['name']) ?></dd></div>
        <div><dt>የተመዘገበበት ቀን</dt><dd><?= htmlspecialchars(formatEthiopianDate($member['created_at'])) ?></dd></div>
    </dl>
</div>
<?php
$modalBodyHtml = ob_get_clean();
$modalTitle = 'የተማሪ ዝርዝር';
include __DIR__ . '/modal.php';
