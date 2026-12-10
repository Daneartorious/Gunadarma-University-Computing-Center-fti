<?php
declare(strict_types=1);

/** @var array<string, mixed> $item */

$title = (string) ($item['title'] ?? 'Berita');
$category = (string) ($item['category'] ?? '');
$date = (string) ($item['date'] ?? '');
$image = (string) ($item['image'] ?? '');
$body = (string) ($item['body'] ?? '');

$breadcrumbs = [
    ['label' => 'Beranda', 'href' => '/'],
    ['label' => 'Berita', 'href' => '/berita'],
    ['label' => $title],
];
?>
<section class="page-hero">
  <div class="container">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <div class="meta-row" style="margin-bottom: 10px; color: rgba(255,255,255,0.85);">
      <?php if ($category !== ''): ?>
        <span class="badge"><?= e($category) ?></span>
      <?php endif; ?>
      <?php if ($date !== ''): ?>
        <time datetime="<?= e($date) ?>"><?= e(format_date_id($date)) ?></time>
      <?php endif; ?>
    </div>
    <h1 class="page-hero__title"><?= e($title) ?></h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="article-wrap">
      <div class="article-media card__media-16x9">
        <?php if ($image !== ''): ?>
          <img src="<?= e(asset($image)) ?>" alt="<?= e($title) ?>" width="800" height="450">
        <?php else: ?>
          <?= placeholder_svg($title, '16:9') ?>
        <?php endif; ?>
      </div>

      <div class="article-body">
        <?= sanitize_html($body) ?>
      </div>

      <div class="article-actions">
        <a class="btn btn--outline btn--sm" href="<?= e(url('/berita')) ?>">
          <?= svg_icon('arrow-left') ?>
          Kembali ke Daftar
        </a>
        <button class="btn btn--outline btn--sm" type="button" data-share-btn data-share-title="<?= e($title) ?>">
          <?= svg_icon('share') ?>
          <span data-share-label>Bagikan</span>
        </button>
      </div>
    </div>
  </div>
</section>
