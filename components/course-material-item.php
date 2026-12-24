<?php
// The page supplies $material (array with title, file_size, file_kind, file_url).
$kind = $material['file_kind'] ?? 'pdf';
$kindLabels = [
    'pdf' => 'ፒዲኤፍ',
    'audio' => 'ድምጽ',
    'doc' => 'ሰነድ',
];
$kindLabel = $kindLabels[$kind] ?? 'ሰነድ';
$iconName = $kind === 'audio' ? 'file-audio' : 'file-text';
$fileUrl = $material['file_url'] ?? '#';
?>
<li class="material-item">
    <span class="material-item__icon material-item__icon--<?= htmlspecialchars($kind) ?>">
        <?= getIcon($iconName) ?>
    </span>
    <div class="material-item__info">
        <div class="material-item__title"><?= htmlspecialchars($material['title']) ?></div>
        <div class="material-item__meta">
            <?= htmlspecialchars($kindLabel) ?> · <?= htmlspecialchars($material['file_size']) ?>
        </div>
    </div>
    <a class="material-item__download"
       href="<?= htmlspecialchars($fileUrl) ?>"
       data-download-name="<?= htmlspecialchars($material['title']) ?>"
       <?= $fileUrl !== '#' ? 'download' : '' ?>>
        <?= getIcon("download") ?>
        <span>አውርድ</span>
    </a>
</li>
