<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */
$programs = $content->collection('programs');
if (count($programs) === 0) {
    return;
}

usort($programs, static fn(array $a, array $b): int => ((int) ($a['order'] ?? 99)) <=> ((int) ($b['order'] ?? 99)));

$eyebrow = (string) $config->get('labels.programs_eyebrow', 'Program Akademik');
$title = (string) $config->get('labels.programs_title', 'Program Studi');
$sub = (string) $config->get('labels.programs_sub', '');

$count = count($programs);
$modifier = $count === 1 ? ' programs-flex--single' : ($count === 2 ? ' programs-flex--two' : '');
?>
<section id="program" class="section">
  <div class="container">
    <header class="section-header section-header--center">
      <span class="eyebrow"><?= e($eyebrow) ?></span>
      <h2 class="section-title"><?= e($title) ?></h2>
      <?php if ($sub !== ''): ?>
        <p class="section-subtitle"><?= e($sub) ?></p>
      <?php endif; ?>
    </header>

    <div class="programs-flex<?= e($modifier) ?>">
      <?php foreach ($programs as $idx => $prog): ?>
        <?php
        $progTitle = (string) ($prog['title'] ?? '');
        $degree = trim((string) ($prog['degree'] ?? ''));
        $summary = (string) ($prog['summary'] ?? '');
        $icon = (string) ($prog['icon'] ?? 'book');
        $image = (string) ($prog['image'] ?? '');
        $progUrl = trim((string) ($prog['url'] ?? ''));
        $indexNum = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
        ?>
        <article class="program-card">
          <?php if ($image !== ''): ?>
            <div class="program-card__photo">
              <img src="<?= e(asset($image)) ?>" alt="<?= e($progTitle) ?>" width="480" height="270" loading="lazy">
            </div>
          <?php else: ?>
            <div class="program-card__strip">
              <span class="program-card__num"><?= e($indexNum) ?></span>
              <span class="program-card__icon" aria-hidden="true">
                <?= svg_icon($icon) ?>
              </span>
            </div>
          <?php endif; ?>

          <div class="program-card__body">
            <h3 class="program-card__title"><?= e($progTitle) ?></h3>
            <?php if ($summary !== ''): ?>
              <p class="program-card__summary"><?= e($summary) ?></p>
            <?php endif; ?>

            <?php if ($degree !== '' || $progUrl !== ''): ?>
              <div class="program-card__footer">
                <?php if ($degree !== ''): ?>
                  <span class="degree-badge">Gelar: <?= e($degree) ?></span>
                <?php endif; ?>

                <?php if ($progUrl !== ''): ?>
                  <a class="program-card__link" href="<?= e(url($progUrl)) ?>" target="_blank" rel="noopener noreferrer">
                    Kunjungi Situs
                    <?= svg_icon('external-link') ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
