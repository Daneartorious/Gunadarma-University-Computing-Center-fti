<?php
declare(strict_types=1);

/** @var array<string, mixed> $item */

$name = (string) ($item['name'] ?? 'Staf Pengajar');
$roleLabel = (string) ($item['role_label'] ?? '');
$category = (string) ($item['category'] ?? '');
$photo = (string) ($item['photo'] ?? '');
$expertise = (array) ($item['expertise'] ?? []);
$bio = (string) ($item['bio'] ?? ($item['summary'] ?? ''));

$breadcrumbs = [
    ['label' => 'Beranda', 'href' => '/'],
    ['label' => 'Staf Pengajar', 'href' => '/staff'],
    ['label' => $name],
];
?>
<section class="page-hero">
  <div class="container">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <?php if ($roleLabel !== ''): ?>
      <span class="badge" style="margin-bottom: 10px;"><?= e($roleLabel) ?></span>
    <?php endif; ?>
    <h1 class="page-hero__title"><?= e($name) ?></h1>
    <?php if ($category !== ''): ?>
      <p class="page-hero__sub"><?= e($category) ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="staff-profile">
      <div class="card">
        <div class="card__media-4x5">
          <?php if ($photo !== ''): ?>
            <img src="<?= e(asset($photo)) ?>" alt="<?= e($name) ?>" width="400" height="500">
          <?php else: ?>
            <?= placeholder_svg(person_initials($name), '4:5') ?>
          <?php endif; ?>
        </div>
      </div>

      <div>
        <?php if (count($expertise) > 0): ?>
          <h2>Bidang Keahlian</h2>
          <div class="filter-bar" style="margin-bottom: 24px;">
            <?php foreach ($expertise as $skill): ?>
              <span class="badge"><?= e((string) $skill) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="article-body">
          <?= sanitize_html($bio) ?>
        </div>

        <div class="article-actions">
          <a class="btn btn--outline btn--sm" href="<?= e(url('/staff')) ?>">
            <?= svg_icon('arrow-left') ?>
            Kembali ke Daftar
          </a>
          <button class="btn btn--outline btn--sm" type="button" data-share-btn data-share-title="<?= e($name) ?>">
            <?= svg_icon('share') ?>
            <span data-share-label>Bagikan</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>
