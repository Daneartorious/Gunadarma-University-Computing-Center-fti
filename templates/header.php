<?php
declare(strict_types=1);

/** @var Config $config */
$siteName = (string) $config->get('identity.name', 'Fakultas');
$university = (string) $config->get('identity.university', '');
$logo = (string) $config->get('identity.logo', '');
$navItems = array_values(array_filter(
    (array) $config->get('nav', []),
    static fn(array $item): bool => !empty($item['enabled']) && !empty($item['label']) && !empty($item['href'])
));
$ctaLabel = (string) $config->get('cta.primary_label', '');
$ctaUrl = (string) $config->get('cta.primary_url', '');
$hasCta = $ctaLabel !== '' && $ctaUrl !== '';
?>
<header class="site-header" data-site-header>
  <div class="container navbar">
    <a class="brand" href="<?= e(url('/')) ?>">
      <?php if ($logo !== ''): ?>
        <span class="brand__emblem">
          <img class="brand__logo" src="<?= e(asset($logo)) ?>" alt="Logo <?= e($siteName) ?>" width="38" height="38">
        </span>
      <?php endif; ?>
      <span class="brand__text">
        <span class="brand__name"><?= e($siteName) ?></span>
        <?php if ($university !== ''): ?>
          <span class="brand__university"><?= e($university) ?></span>
        <?php endif; ?>
      </span>
    </a>

    <?php if (count($navItems) > 0): ?>
      <nav class="navbar__nav" aria-label="Navigasi Utama">
        <ul class="nav-list">
          <?php foreach ($navItems as $item): ?>
            <li>
              <a class="nav-link" data-nav-link href="<?= e(url((string) $item['href'])) ?>">
                <?= e((string) $item['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    <?php endif; ?>

    <?php if ($hasCta): ?>
      <div class="navbar__actions">
        <a class="btn btn--hero-primary btn--sm" href="<?= e(url($ctaUrl)) ?>">
          <?= e($ctaLabel) ?>
        </a>
      </div>
    <?php endif; ?>

    <button class="nav-toggle" type="button" data-nav-toggle aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-drawer">
      <?= svg_icon('menu') ?>
    </button>
  </div>
</header>

<div class="drawer-backdrop" data-drawer-backdrop></div>
<aside class="mobile-drawer" id="mobile-drawer" data-mobile-drawer aria-hidden="true" aria-label="Menu Mobile">
  <div class="mobile-drawer__head">
    <span class="mobile-drawer__title"><?= e($siteName) ?></span>
    <button class="mobile-drawer__close" type="button" data-drawer-close aria-label="Tutup menu">
      <?= svg_icon('x') ?>
    </button>
  </div>

  <?php if (count($navItems) > 0): ?>
    <ul class="mobile-drawer__links">
      <?php foreach ($navItems as $item): ?>
        <li>
          <a href="<?= e(url((string) $item['href'])) ?>"><?= e((string) $item['label']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <?php if ($hasCta): ?>
    <div class="mobile-drawer__cta">
      <a class="btn btn--primary" href="<?= e(url($ctaUrl)) ?>">
        <?= e($ctaLabel) ?>
      </a>
    </div>
  <?php endif; ?>
</aside>
