<?php
declare(strict_types=1);

/** @var Content $content */
$features = $content->page('features');
if (count($features) === 0) {
    return;
}
?>
<section id="features" class="section section--surface">
  <div class="container">
    <header class="section-header section-header--center">
      <span class="eyebrow">Keunggulan Kami</span>
      <h2 class="section-title">Mengapa Memilih Fakultas Kami</h2>
    </header>

    <div class="grid-3">
      <?php foreach ($features as $feature): ?>
        <article class="feature-card">
          <div class="feature-card__icon">
            <?= svg_icon((string) ($feature['icon'] ?? 'award')) ?>
          </div>
          <h3 class="card__title"><?= e((string) ($feature['title'] ?? '')) ?></h3>
          <p class="card__summary" style="-webkit-line-clamp: unset;">
            <?= e((string) ($feature['description'] ?? '')) ?>
          </p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
