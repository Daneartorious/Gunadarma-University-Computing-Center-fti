<?php
declare(strict_types=1);

/** @var Content $content */
$allFacilities = $content->collection('facilities');
if (count($allFacilities) === 0) {
    return;
}
$items = $content->featuredOrLatest($allFacilities, 6);
?>
<section id="facilities" class="section section--surface">
  <div class="container">
    <header class="section-header section-header--split">
      <div>
        <span class="eyebrow">Sarana &amp; Prasarana</span>
        <h2 class="section-title">Fasilitas Kampus</h2>
      </div>
      <a class="section-link" href="<?= e(url('/fasilitas')) ?>">
        Lihat Semua Fasilitas
        <?= svg_icon('arrow-right') ?>
      </a>
    </header>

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
            <h3 class="card__title"><?= e($title) ?></h3>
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
  </div>
</section>
