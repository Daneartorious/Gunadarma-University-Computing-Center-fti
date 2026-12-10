<?php
declare(strict_types=1);

/** @var Config $config */
$eyebrow = (string) $config->get('cta_banner.eyebrow', '');
$title = (string) $config->get('cta_banner.title', '');
$subtitle = (string) $config->get('cta_banner.subtitle', '');

$primaryLabel = (string) $config->get('cta.primary_label', '');
$primaryUrl = (string) $config->get('cta.primary_url', '');
if ($primaryLabel === '' || $primaryUrl === '') {
    $primaryLabel = (string) $config->get('cta_banner.primary_label', '');
    $primaryUrl = (string) $config->get('cta_banner.primary_url', '');
}

$secondaryLabel = (string) $config->get('cta.visit_label', '');
$secondaryUrl = (string) $config->get('cta.visit_url', '');
if ($secondaryLabel === '' || $secondaryUrl === '') {
    $secondaryLabel = (string) $config->get('cta_banner.secondary_label', '');
    $secondaryUrl = (string) $config->get('cta_banner.secondary_url', '');
}

if ($title === '' && $primaryUrl === '') {
    return;
}
?>
<section class="section cta-banner">
  <div class="container cta-banner__inner">
    <div>
      <?php if ($eyebrow !== ''): ?>
        <span class="cta-banner__eyebrow"><?= e($eyebrow) ?></span>
      <?php endif; ?>
      <?php if ($title !== ''): ?>
        <h2 class="cta-banner__title"><?= e($title) ?></h2>
      <?php endif; ?>
      <?php if ($subtitle !== ''): ?>
        <p class="cta-banner__sub"><?= e($subtitle) ?></p>
      <?php endif; ?>
    </div>

    <?php if (($primaryLabel !== '' && $primaryUrl !== '') || ($secondaryLabel !== '' && $secondaryUrl !== '')): ?>
      <div class="cta-banner__actions">
        <?php if ($primaryLabel !== '' && $primaryUrl !== ''): ?>
          <a class="btn btn--hero-primary" href="<?= e(url($primaryUrl)) ?>">
            <?= e($primaryLabel) ?>
          </a>
        <?php endif; ?>
        <?php if ($secondaryLabel !== '' && $secondaryUrl !== ''): ?>
          <a class="btn btn--hero-secondary" href="<?= e(url($secondaryUrl)) ?>">
            <?= e($secondaryLabel) ?>
          </a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
