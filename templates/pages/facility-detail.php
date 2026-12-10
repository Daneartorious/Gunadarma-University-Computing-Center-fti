<?php
declare(strict_types=1);

/** @var array<string, mixed> $item */
/** @var array<int, array<string, mixed>> $relatedItems */

$title = (string) ($item['title'] ?? 'Fasilitas');
$category = (string) ($item['category'] ?? '');
$image = (string) ($item['image'] ?? '');
$body = (string) ($item['body'] ?? '');
$highlights = (array) ($item['highlights'] ?? []);

$breadcrumbs = [
    ['label' => 'Beranda', 'href' => '/'],
    ['label' => 'Fasilitas', 'href' => '/fasilitas'],
    ['label' => $title],
];
?>
<section class="page-hero">
  <div class="container">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <?php if ($category !== ''): ?>
      <span class="badge" style="margin-bottom: 10px;"><?= e($category) ?></span>
    <?php endif; ?>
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

      <?php if (count($highlights) > 0): ?>
        <div class="highlights-box">
          <h3>Sarana &amp; Prasarana</h3>
          <ul class="highlights-list">
            <?php foreach ($highlights as $point): ?>
              <li>
                <?= svg_icon('check') ?>
                <span><?= e((string) $point) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="article-actions">
        <a class="btn btn--outline btn--sm" href="<?= e(url('/fasilitas')) ?>">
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
