<?php
declare(strict_types=1);

/** @var Content $content */
/** @var string $activeCategory */
/** @var int $currentPage */

$allItems = $content->collection('staff');
$categories = $content->categories($allItems);
$filtered = $content->filterByCategory($allItems, $activeCategory);
$pagination = $content->paginate($filtered, $currentPage, 12);
$items = $pagination['items'];

$breadcrumbs = [
    ['label' => 'Beranda', 'href' => '/'],
    ['label' => 'Staf Pengajar'],
];
$basePath = '/staff';
?>
<section class="page-hero">
  <div class="container">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <h1 class="page-hero__title">Staf Pengajar</h1>
    <p class="page-hero__sub">Profil tenaga pendidik dan bidang keahlian akademik.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php require __DIR__ . '/../partials/filter-chips.php'; ?>

    <?php if (count($items) === 0): ?>
      <?php
      $emptyTitle = $activeCategory !== '' ? 'Tidak ada data untuk kategori ini' : 'Belum Ada Data Staf Pengajar';
      $emptyMessage = $activeCategory !== ''
          ? 'Coba pilih kategori lain atau reset filter untuk melihat seluruh daftar.'
          : 'Daftar staf pengajar belum dipublikasikan untuk saat ini.';
      $emptyActionLabel = $activeCategory !== '' ? 'Reset Filter' : 'Kembali ke Beranda';
      $emptyActionUrl = $activeCategory !== '' ? '/staff' : '/';
      require __DIR__ . '/../partials/empty-state.php';
      ?>
    <?php else: ?>
      <div class="grid-3">
        <?php foreach ($items as $person): ?>
          <?php
          $id = (string) ($person['id'] ?? '');
          $name = (string) ($person['name'] ?? '');
          $photo = (string) ($person['photo'] ?? '');
          ?>
          <article class="card">
            <div class="card__media-4x5">
              <?php if ($photo !== ''): ?>
                <img src="<?= e(asset($photo)) ?>" alt="<?= e($name) ?>" width="400" height="500" loading="lazy">
              <?php else: ?>
                <?= placeholder_svg(person_initials($name), '4:5') ?>
              <?php endif; ?>
            </div>
            <div class="card__body">
              <?php if (!empty($person['role_label'])): ?>
                <div class="meta-row"><span class="badge"><?= e((string) $person['role_label']) ?></span></div>
              <?php endif; ?>
              <h2 class="card__title"><?= e($name) ?></h2>
              <?php if (!empty($person['summary'])): ?>
                <p class="card__summary"><?= e((string) $person['summary']) ?></p>
              <?php endif; ?>
              <a class="card__link" href="<?= e(url('/staff/' . $id)) ?>">
                Lihat Profil <?= svg_icon('arrow-right') ?>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php require __DIR__ . '/../partials/pagination.php'; ?>
    <?php endif; ?>
  </div>
</section>
