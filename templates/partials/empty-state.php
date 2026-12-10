<?php
declare(strict_types=1);

/** @var string $emptyTitle */
/** @var string $emptyMessage */
/** @var string $emptyActionLabel */
/** @var string $emptyActionUrl */
?>
<div class="empty-state" role="status">
  <div class="empty-state__icon">
    <?= svg_icon('info') ?>
  </div>
  <h3><?= e($emptyTitle ?? 'Belum Ada Data') ?></h3>
  <p class="section-subtitle"><?= e($emptyMessage ?? 'Data untuk bagian ini belum tersedia saat ini.') ?></p>
  <?php if (!empty($emptyActionUrl)): ?>
    <div style="margin-top: 20px;">
      <a class="btn btn--outline btn--sm" href="<?= e(url($emptyActionUrl)) ?>">
        <?= e($emptyActionLabel ?? 'Kembali ke Beranda') ?>
      </a>
    </div>
  <?php endif; ?>
</div>
