<?php
declare(strict_types=1);

/** @var Content $content */
$allNews = $content->collection('news');
if (count($allNews) === 0) {
    return;
}
$items = $content->featuredOrLatest($allNews, 3, true);
?>
<section id="news" class="section">
  <div class="container">
    <header class="section-header section-header--split">
      <div>
        <span class="eyebrow">Kabar Kampus</span>
        <h2 class="section-title">Berita &amp; Kegiatan Terbaru</h2>
      </div>
      <a class="section-link" href="<?= e(url('/berita')) ?>">
        Lihat Semua Berita
        <?= svg_icon('arrow-right') ?>
      </a>
    </header>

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
            <h3 class="card__title"><?= e($title) ?></h3>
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
  </div>
</section>
