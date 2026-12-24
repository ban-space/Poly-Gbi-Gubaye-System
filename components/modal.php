<?php
// The page supplies $modalId, $modalTitle, $modalBodyHtml.
?>
<div class="modal-backdrop" id="<?= htmlspecialchars($modalId) ?>" role="dialog" aria-modal="true" aria-labelledby="<?= htmlspecialchars($modalId) ?>-title" hidden>
    <div class="modal-dialog">
        <div class="modal-dialog__header">
            <h3 id="<?= htmlspecialchars($modalId) ?>-title"><?= htmlspecialchars($modalTitle) ?></h3>
            <button type="button" class="modal-dialog__close" data-modal-close aria-label="ዝጋ">
                <?= getIcon("close") ?>
            </button>
        </div>
        <div class="modal-dialog__body">
            <?= $modalBodyHtml ?>
        </div>
    </div>
</div>
