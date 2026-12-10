<?php
declare(strict_types=1);

/** @var Content $content */
$allStaff = $content->collection('staff');
if (count($allStaff) === 0) {
    return;
}
$items = $content->featuredOrLatest($allStaff, 6);
?>
<section id="staff" class="section">
  <div class="container">
    <header class="section-header section-header--split">
      <div>
        <span class="eyebrow">Tenaga Pendidik</span>
        <h2 class="section-title">Staf Pengajar</h2>
      </div>
      <a class="section-link" href="<?= e(url('/staff')) ?>">
        Lihat Semua Staf Pengajar
        <?= svg_icon('arrow-right') ?>
      </a>
    </header>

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
            <h3 class="card__title"><?= e($name) ?></h3>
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
  </div>
</section>
