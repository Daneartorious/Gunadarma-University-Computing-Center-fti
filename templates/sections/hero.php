<?php
declare(strict_types=1);

/** @var Config $config */
$siteName = (string) $config->get('identity.name', 'Fakultas');
$university = (string) $config->get('identity.university', '');
$tagline = (string) $config->get('identity.tagline', '');
$description = (string) $config->get('identity.description', '');

$badge = (string) $config->get('hero.badge', $university);
$stars = max(0, min(5, (int) $config->get('hero.stars', 0)));

$ctaPrimaryLabel = (string) $config->get('cta.primary_label', '');
$ctaPrimaryUrl = (string) $config->get('cta.primary_url', '');
$heroPrimaryLabel = $ctaPrimaryLabel !== '' ? $ctaPrimaryLabel : (string) $config->get('hero.primary_label', '');
$heroPrimaryUrl = $ctaPrimaryUrl !== '' ? $ctaPrimaryUrl : (string) $config->get('hero.primary_url', '');
$heroSecondaryLabel = (string) $config->get('hero.secondary_label', '');
$heroSecondaryUrl = (string) $config->get('hero.secondary_url', '');
$heroImage = (string) $config->get('hero.image', '/assets/img/hero-campus.svg');
$highlightPhrase = trim((string) $config->get('hero.highlight_phrase', ''));
?>
<section id="home" class="hero">
  <?php if ($heroImage !== ''): ?>
    <div class="hero__media" aria-hidden="true">
      <img src="<?= e(asset($heroImage)) ?>" alt="">
    </div>
  <?php endif; ?>
  <div class="hero__scrim" aria-hidden="true"></div>

  <div class="container hero__inner">
    <div class="hero__content">
      <?php if ($badge !== '' || $stars > 0): ?>
        <div class="hero__eyebrow-row">
          <?php if ($badge !== ''): ?>
            <span class="hero__eyebrow"><?= e($badge) ?></span>
          <?php endif; ?>
          <?php if ($stars > 0): ?>
            <span class="hero__stars" aria-label="<?= e((string) $stars) ?> bintang">
              <?php for ($i = 0; $i < $stars; $i++): ?>
                <?= svg_icon('star') ?>
              <?php endfor; ?>
            </span>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <h1 class="hero__title">
        <?php
        $highlightPos = $highlightPhrase !== '' ? stripos($siteName, $highlightPhrase) : false;
        if ($highlightPos !== false):
          $before = substr($siteName, 0, $highlightPos);
          $match = substr($siteName, $highlightPos, strlen($highlightPhrase));
          $after = substr($siteName, $highlightPos + strlen($highlightPhrase));
        ?>
          <span><?= e($before) ?><mark class="hero__highlight"><?= e($match) ?></mark><?= e($after) ?></span>
        <?php else: ?>
          <span><?= e($siteName) ?></span>
        <?php endif; ?>
        <?php if ($university !== ''): ?>
          <span class="hero__title-uni"><?= e($university) ?></span>
        <?php endif; ?>
      </h1>

      <?php if ($tagline !== ''): ?>
        <p class="hero__tagline"><?= e($tagline) ?></p>
      <?php endif; ?>

      <?php if ($description !== ''): ?>
        <p class="hero__lead"><?= e($description) ?></p>
      <?php endif; ?>

      <?php if (($heroPrimaryLabel !== '' && $heroPrimaryUrl !== '') || ($heroSecondaryLabel !== '' && $heroSecondaryUrl !== '')): ?>
        <div class="hero__actions">
          <?php if ($heroPrimaryLabel !== '' && $heroPrimaryUrl !== ''): ?>
            <a class="btn btn--hero-primary" href="<?= e(url($heroPrimaryUrl)) ?>">
              <?= e($heroPrimaryLabel) ?>
            </a>
          <?php endif; ?>
          <?php if ($heroSecondaryLabel !== '' && $heroSecondaryUrl !== ''): ?>
            <a class="btn btn--hero-secondary" href="<?= e(url($heroSecondaryUrl)) ?>">
              <?= e($heroSecondaryLabel) ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
