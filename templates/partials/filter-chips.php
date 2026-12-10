<?php
declare(strict_types=1);

/** @var array<int, string> $categories */
/** @var string $activeCategory */
/** @var string $basePath */

if (count($categories) <= 1) {
    return;
}
?>
<div class="filter-bar" role="group" aria-label="Filter kategori">
  <a class="chip<?= $activeCategory === '' ? ' is-active' : '' ?>"
     href="<?= e(url($basePath)) ?>"
     aria-pressed="<?= $activeCategory === '' ? 'true' : 'false' ?>">
    Semua
  </a>
  <?php foreach ($categories as $cat): ?>
    <?php $isActive = strcasecmp($activeCategory, $cat) === 0; ?>
    <a class="chip<?= $isActive ? ' is-active' : '' ?>"
       href="<?= e(url($basePath . '?kategori=' . urlencode($cat))) ?>"
       aria-pressed="<?= $isActive ? 'true' : 'false' ?>">
      <?= e($cat) ?>
    </a>
  <?php endforeach; ?>
</div>
