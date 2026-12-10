<?php
declare(strict_types=1);

/** @var array{page: int, total_pages: int} $pagination */
/** @var string $basePath */
/** @var string $activeCategory */

$current = $pagination['page'] ?? 1;
$totalPages = $pagination['total_pages'] ?? 1;

if ($totalPages <= 1) {
    return;
}

$buildPageUrl = static function (int $pageNum) use ($basePath, $activeCategory): string {
    $params = [];
    if ($activeCategory !== '') {
        $params['kategori'] = $activeCategory;
    }
    if ($pageNum > 1) {
        $params['page'] = $pageNum;
    }
    $query = count($params) > 0 ? '?' . http_build_query($params) : '';
    return url($basePath . $query);
};
?>
<nav class="pagination" aria-label="Navigasi halaman">
  <?php if ($current > 1): ?>
    <a class="page-link" href="<?= e($buildPageUrl($current - 1)) ?>" aria-label="Halaman sebelumnya">Sebelumnya</a>
  <?php endif; ?>

  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a class="page-link<?= $i === $current ? ' is-active' : '' ?>"
       href="<?= e($buildPageUrl($i)) ?>"
       <?= $i === $current ? 'aria-current="page"' : '' ?>>
      <?= $i ?>
    </a>
  <?php endfor; ?>

  <?php if ($current < $totalPages): ?>
    <a class="page-link" href="<?= e($buildPageUrl($current + 1)) ?>" aria-label="Halaman berikutnya">Berikutnya</a>
  <?php endif; ?>
</nav>
