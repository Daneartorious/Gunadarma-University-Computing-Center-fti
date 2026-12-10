<?php
declare(strict_types=1);

/** @var Content $content */
/** @var string $activeCategory */
/** @var int $currentPage */

$allItems = $content->collection('news');
usort($allItems, static fn(array $a, array $b): int => strcmp((string) ($b['date'] ?? ''), (string) ($a['date'] ?? '')));

$categories = $content->categories($allItems);
$filtered = $content->filterByCategory($allItems, $activeCategory);
$pagination = $content->paginate($filtered, $currentPage, 9);
$items = $pagination['items'];

$breadcrumbs = [
    ['label' => 'Beranda', 'href' => '/'],
    ['label' => 'Berita'],
];
$basePath = '/berita';
?>
<section class="page-hero">
  <div class="container">
    <?php require __DIR__ . '/../partials/breadcrumb.php'; ?>
    <h1 class="page-hero__title">Berita &amp; Kegiatan</h1>
    <p class="page-hero__sub">Informasi kegiatan akademik, penelitian, dan pengabdian masyarakat.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php require __DIR__ . '/../partials/filter-chips.php'; ?>

    <?php if (count($items) === 0): ?>
      <?php
      $emptyTitle = $activeCategory !== '' ? 'Tidak ada berita untuk kategori ini' : 'Belum Ada Berita';
      $emptyMessage = $activeCategory !== ''
          ? 'Coba pilih kategori lain atau reset filter untuk melihat seluruh berita.'
          : 'Berita dan pengumuman fakultas belum dipublikasikan untuk saat ini.';
      $emptyActionLabel = $activeCategory !== '' ? 'Reset Filter' : 'Kembali ke Beranda';
      $emptyActionUrl = $activeCategory !== '' ? '/berita' : '/';
      require __DIR__ . '/../partials/empty-state.php';
      ?>
    <?php else: ?>
      <div class="grid-3">
        <?php foreach ($items as $post): ?>
          <?php
          $id = (string) ($post['id'] ?? '');
          $title = (string) ($post['title'] ?? '');
          $image = (string) ($post['image'] ?? '');
          $date = (string) ($post['date'] ?? '');
          ?>
          <article class="card">
            <div class="card__media-16x10">
              <?php if ($image !== ''): ?>
                <img src="<?= e(asset($image)) ?>" alt="<?= e($title) ?>" width="480" height="300" loading="lazy">
              <?php else: ?>
                <?= placeholder_svg($title, '16:10') ?>
              <?php endif; ?>
            </div>
            <div class="card__body">
              <div class="meta-row">
                <?php if (!empty($post['category'])): ?>
                  <span class="badge"><?= e((string) $post['category']) ?></span>
                <?php endif; ?>
                <?php if ($date !== ''): ?>
                  <time datetime="<?= e($date) ?>"><?= e(format_date_id($date)) ?></time>
                <?php endif; ?>
              </div>
              <h2 class="card__title"><?= e($title) ?></h2>
              <?php if (!empty($post['excerpt'])): ?>
                <p class="card__summary"><?= e((string) $post['excerpt']) ?></p>
              <?php endif; ?>
              <a class="card__link" href="<?= e(url('/berita/' . $id)) ?>">
                Baca Selengkapnya <?= svg_icon('arrow-right') ?>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php require __DIR__ . '/../partials/pagination.php'; ?>
    <?php endif; ?>
  </div>
</section>
