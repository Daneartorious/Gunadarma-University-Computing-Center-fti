<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */
$orgItems = $content->collection('organization');
if (count($orgItems) === 0) {
    return;
}

$tier1 = array_values(array_filter($orgItems, static fn(array $item): bool => (int) ($item['tier'] ?? 2) === 1));
$tier2 = array_values(array_filter($orgItems, static fn(array $item): bool => (int) ($item['tier'] ?? 2) !== 1));

$eyebrow = (string) $config->get('labels.organization_eyebrow', 'Tata Kelola Fakultas');
$title = (string) $config->get('labels.organization_title', 'Struktur Organisasi');
$sub = (string) $config->get('labels.organization_sub', '');
?>
<section id="organization" class="section section--surface">
  <div class="container">
    <header class="section-header section-header--center">
      <span class="eyebrow"><?= e($eyebrow) ?></span>
      <h2 class="section-title"><?= e($title) ?></h2>
      <?php if ($sub !== ''): ?>
        <p class="section-subtitle"><?= e($sub) ?></p>
      <?php endif; ?>
    </header>

    <?php if (count($tier1) > 0): ?>
      <div class="org-lead-wrap">
        <?php foreach ($tier1 as $leader): ?>
          <?php
          $name = (string) ($leader['name'] ?? '');
          $role = (string) ($leader['role'] ?? '');
          $photo = (string) ($leader['photo'] ?? '');
          ?>
          <article class="org-spotlight">
            <div class="org-avatar org-avatar--lead" aria-hidden="<?= $photo === '' ? 'true' : 'false' ?>">
              <?php if ($photo !== ''): ?>
                <img src="<?= e(asset($photo)) ?>" alt="<?= e($name) ?>" width="88" height="88" loading="lazy">
              <?php else: ?>
                <span><?= e(person_initials($name)) ?></span>
              <?php endif; ?>
            </div>
            <div class="org-spotlight__info">
              <?php if ($role !== ''): ?>
                <span class="org-role-label"><?= e($role) ?></span>
              <?php endif; ?>
              <h3 class="org-card__name"><?= e($name) ?></h3>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (count($tier2) > 0): ?>
      <div class="org-grid">
        <?php foreach ($tier2 as $member): ?>
          <?php
          $name = (string) ($member['name'] ?? '');
          $role = (string) ($member['role'] ?? '');
          $photo = (string) ($member['photo'] ?? '');
          ?>
          <article class="org-card">
            <div class="org-avatar" aria-hidden="<?= $photo === '' ? 'true' : 'false' ?>">
              <?php if ($photo !== ''): ?>
                <img src="<?= e(asset($photo)) ?>" alt="<?= e($name) ?>" width="72" height="72" loading="lazy">
              <?php else: ?>
                <span><?= e(person_initials($name)) ?></span>
              <?php endif; ?>
            </div>
            <?php if ($role !== ''): ?>
              <span class="org-role-label"><?= e($role) ?></span>
            <?php endif; ?>
            <h3 class="org-card__name"><?= e($name) ?></h3>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
