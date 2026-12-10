<?php
declare(strict_types=1);

/** @var array<int, array{label: string, href?: string}> $breadcrumbs */
if (empty($breadcrumbs)) {
    return;
}
?>
<nav aria-label="Breadcrumb">
  <ol class="breadcrumb">
    <?php foreach ($breadcrumbs as $idx => $crumb): ?>
      <?php $isLast = $idx === array_key_last($breadcrumbs); ?>
      <?php if ($idx > 0): ?>
        <li class="breadcrumb__sep" aria-hidden="true">/</li>
      <?php endif; ?>
      <li>
        <?php if (!$isLast && !empty($crumb['href'])): ?>
          <a href="<?= e(url($crumb['href'])) ?>"><?= e($crumb['label']) ?></a>
        <?php else: ?>
          <span aria-current="page"><?= e($crumb['label']) ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
