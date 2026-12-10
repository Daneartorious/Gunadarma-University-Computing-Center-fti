<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */
$steps = $content->page('admissions');
if (count($steps) === 0) {
    return;
}
$title = (string) $config->get('labels.admissions_title', 'Alur Pendaftaran');
?>
<section id="register" class="section section--surface">
  <div class="container">
    <header class="section-header section-header--center">
      <span class="eyebrow">Pendaftaran</span>
      <h2 class="section-title"><?= e($title) ?></h2>
    </header>

    <div class="steps-grid">
      <?php foreach ($steps as $step): ?>
        <article class="step-card">
          <span class="step-card__num"><?= e((string) ($step['step'] ?? '')) ?></span>
          <h3 class="card__title"><?= e((string) ($step['title'] ?? '')) ?></h3>
          <p class="card__summary" style="-webkit-line-clamp: unset;">
            <?= e((string) ($step['description'] ?? '')) ?>
          </p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
