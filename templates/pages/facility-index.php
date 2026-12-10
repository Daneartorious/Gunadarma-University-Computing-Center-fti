<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */
/** @var string $activeCategory */
/** @var int $currentPage */

$allItems = $content->collection('facilities');
$categories = $content->categories($allItems);
$filtered = $content->filterByCategory($allItems, $activeCategory);
$pagination = $content->paginate($filtered, $currentPage, 12);
$items = $pagination['items'];

$breadcrumbs = [
    ['label' => 'Beranda', 'href' => '/'],
    ['label' => 'Fasilitas'],
];
$basePath = '/fasilitas';
?>
<section class="page-hero">
  <div class="container">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <h1 class="page-hero__title">Fasilitas</h1>
    <p class="page-hero__sub">Sarana dan prasarana penunjang kegiatan akademik, praktikum, dan riset.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php require __DIR__ . '/../partials/filter-chips.php'; ?>

    <?php if (count($items) === 0): ?>
      <?php
      $emptyTitle = $activeCategory !== '' ? 'Tidak ada data untuk kategori ini' : 'Belum Ada Data Fasilitas';
      $emptyMessage = $activeCategory !== ''
          ? 'Coba pilih kategori lain atau reset filter untuk melihat seluruh daftar.'
          : 'Daftar fasilitas belum dipublikasikan untuk saat ini.';
      $emptyActionLabel = $activeCategory !== '' ? 'Reset Filter' : 'Kembali ke Beranda';
      $emptyActionUrl = $activeCategory !== '' ? '/fasilitas' : '/';
      require __DIR__ . '/../partials/empty-state.php';
      ?>
    <?php else: ?>
      <div class="grid-3">
        <?php foreach ($items as $item): ?>
          <?php
          $id = (string) ($item['id'] ?? '');
          $title = (string) ($item['title'] ?? '');
          $image = (string) ($item['image'] ?? '');
          ?>
          <article class="card">
            <div class="card__media-16x9">
              <?php if ($image !== ''): ?>
                <img src="<?= e(asset($image)) ?>" alt="<?= e($title) ?>" width="480" height="270" loading="lazy">
              <?php else: ?>
                <?= placeholder_svg($title, '16:9') ?>
              <?php endif; ?>
            </div>
            <div class="card__body">
              <?php if (!empty($item['category'])): ?>
                <div class="meta-row"><span class="badge"><?= e((string) $item['category']) ?></span></div>
              <?php endif; ?>
              <h2 class="card__title"><?= e($title) ?></h2>
              <?php if (!empty($item['summary'])): ?>
                <p class="card__summary"><?= e((string) $item['summary']) ?></p>
              <?php endif; ?>
              <a class="card__link" href="<?= e(url('/fasilitas/' . $id)) ?>">
                Detail <?= svg_icon('arrow-right') ?>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php require __DIR__ . '/../partials/pagination.php'; ?>
    <?php endif; ?>
  </div>
</section>
