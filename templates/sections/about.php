<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */
$about = $content->page('about');
$vision = trim((string) ($about['vision'] ?? ''));
$missions = array_values(array_filter((array) ($about['missions'] ?? []), static fn($m): bool => trim((string) $m) !== ''));
$goals = array_values(array_filter((array) ($about['goals'] ?? []), static fn($g): bool => trim((string) $g) !== ''));

if ($vision === '' && count($missions) === 0 && count($goals) === 0) {
    return;
}

$eyebrow = (string) $config->get('labels.about_eyebrow', 'Arah dan Tujuan');
$configuredTitle = (string) $config->get('labels.about_title', '');
$title = $configuredTitle !== ''
    ? $configuredTitle
    : (count($goals) > 0 ? 'Visi, Misi dan Tujuan' : 'Visi dan Misi');

$colCount = ($vision !== '' ? 1 : 0) + (count($missions) > 0 ? 1 : 0) + (count($goals) > 0 ? 1 : 0);
$gridModifier = $colCount >= 3 ? ' vmt-grid--3' : ($colCount === 2 ? ' vmt-grid--2' : ' vmt-grid--1');
?>
<section id="about" class="section">
  <div class="container">
    <header class="section-header section-header--center">
      <span class="eyebrow"><?= e($eyebrow) ?></span>
      <h2 class="section-title"><?= e($title) ?></h2>
    </header>

    <div class="vmt-grid<?= e($gridModifier) ?>">
      <?php if ($vision !== ''): ?>
        <article class="vmt-card vmt-card--dark" data-expandable-card>
          <div class="vmt-card__head">
            <span class="vmt-card__num">01</span>
            <h3 class="vmt-card__title">Visi</h3>
          </div>
          <div class="vmt-card__body" data-expandable-body>
            <p class="vmt-card__text"><?= e($vision) ?></p>
            <div class="vmt-card__fade" aria-hidden="true"></div>
          </div>
          <button type="button" class="vmt-card__toggle" data-expandable-toggle aria-expanded="false" hidden>
            <span data-toggle-label>Selengkapnya</span>
            <?= svg_icon('chevron-down') ?>
          </button>
        </article>
      <?php endif; ?>

      <?php if (count($missions) > 0): ?>
        <article class="vmt-card vmt-card--light" data-expandable-card>
          <div class="vmt-card__head">
            <span class="vmt-card__num">02</span>
            <h3 class="vmt-card__title">Misi</h3>
          </div>
          <div class="vmt-card__body" data-expandable-body>
            <ol class="vmt-list">
              <?php foreach ($missions as $mission): ?>
                <li><?= e((string) $mission) ?></li>
              <?php endforeach; ?>
            </ol>
            <div class="vmt-card__fade" aria-hidden="true"></div>
          </div>
          <button type="button" class="vmt-card__toggle" data-expandable-toggle aria-expanded="false" hidden>
            <span data-toggle-label>Selengkapnya</span>
            <?= svg_icon('chevron-down') ?>
          </button>
        </article>
      <?php endif; ?>

      <?php if (count($goals) > 0): ?>
        <article class="vmt-card vmt-card--light" data-expandable-card>
          <div class="vmt-card__head">
            <span class="vmt-card__num">03</span>
            <h3 class="vmt-card__title">Tujuan</h3>
          </div>
          <div class="vmt-card__body" data-expandable-body>
            <ol class="vmt-list">
              <?php foreach ($goals as $goal): ?>
                <li><?= e((string) $goal) ?></li>
              <?php endforeach; ?>
            </ol>
            <div class="vmt-card__fade" aria-hidden="true"></div>
          </div>
          <button type="button" class="vmt-card__toggle" data-expandable-toggle aria-expanded="false" hidden>
            <span data-toggle-label>Selengkapnya</span>
            <?= svg_icon('chevron-down') ?>
          </button>
        </article>
      <?php endif; ?>
    </div>
  </div>
</section>
