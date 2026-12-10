<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */

$siteName = (string) $config->get('identity.name', 'Fakultas');
$university = (string) $config->get('identity.university', '');
$description = (string) $config->get('identity.description', '');
$logo = (string) $config->get('identity.logo', '');

$navItems = array_values(array_filter(
    (array) $config->get('nav', []),
    static fn(array $item): bool => !empty($item['enabled']) && !empty($item['label']) && !empty($item['href'])
));

$facilities = $content->featuredOrLatest($content->collection('facilities'), 3);
$programs = $content->collection('programs');
usort($programs, static fn(array $a, array $b): int => ((int) ($a['order'] ?? 99)) <=> ((int) ($b['order'] ?? 99)));

$address = (string) $config->get('contact.address', '');
$phone = (string) $config->get('contact.phone', '');
$email = (string) $config->get('contact.email', '');
$mapUrl = (string) $config->get('contact.map_url', '');

$socialLinks = array_values(array_filter(
    (array) $config->get('social_links', []),
    static fn(array $item): bool => !empty($item['url']) && !empty($item['platform'])
));
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <?php if ($logo !== ''): ?>
            <span class="brand__emblem">
              <img src="<?= e(asset($logo)) ?>" alt="Logo <?= e($siteName) ?>" width="38" height="38" loading="lazy">
            </span>
          <?php endif; ?>
          <div>
            <div class="footer-brand__name"><?= e($siteName) ?></div>
            <?php if ($university !== ''): ?>
              <div class="footer-brand__uni"><?= e($university) ?></div>
            <?php endif; ?>
          </div>
        </div>
        <?php if ($description !== ''): ?>
          <p class="footer-desc"><?= e($description) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <h3 class="footer-heading">Tautan Cepat</h3>
        <ul class="footer-links">
          <?php foreach ($navItems as $item): ?>
            <li><a href="<?= e(url((string) $item['href'])) ?>"><?= e((string) $item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <?php if (count($facilities) > 0): ?>
          <h3 class="footer-heading">Fasilitas Utama</h3>
          <ul class="footer-links">
            <?php foreach ($facilities as $fac): ?>
              <li>
                <a href="<?= e(url('/fasilitas/' . (string) ($fac['id'] ?? ''))) ?>">
                  <?= e((string) ($fac['title'] ?? '')) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php elseif (count($programs) > 0): ?>
          <h3 class="footer-heading">Program Studi</h3>
          <ul class="footer-links">
            <?php foreach (array_slice($programs, 0, 5) as $prog): ?>
              <?php $progHref = !empty($prog['url']) ? (string) $prog['url'] : '/#program'; ?>
              <li>
                <a href="<?= e(url($progHref)) ?>"<?= !empty($prog['url']) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                  <?= e((string) ($prog['title'] ?? '')) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <div>
        <h3 class="footer-heading">Kontak</h3>
        <ul class="footer-contact">
          <?php if ($address !== ''): ?>
            <li>
              <?= svg_icon('map-pin') ?>
              <?php if ($mapUrl !== ''): ?>
                <a href="<?= e(url($mapUrl)) ?>" target="_blank" rel="noopener noreferrer"><?= e($address) ?></a>
              <?php else: ?>
                <span><?= e($address) ?></span>
              <?php endif; ?>
            </li>
          <?php endif; ?>

          <?php if ($phone !== ''): ?>
            <li>
              <?= svg_icon('phone') ?>
              <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone) ?? $phone) ?>"><?= e($phone) ?></a>
            </li>
          <?php endif; ?>

          <?php if ($email !== ''): ?>
            <li>
              <?= svg_icon('mail') ?>
              <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
            </li>
          <?php endif; ?>
        </ul>

        <?php if (count($socialLinks) > 0): ?>
          <div class="footer-socials">
            <?php foreach ($socialLinks as $social): ?>
              <a class="social-btn"
                 href="<?= e(url((string) $social['url'])) ?>"
                 target="_blank"
                 rel="noopener noreferrer"
                 aria-label="<?= e((string) ($social['label'] ?? $social['platform'])) ?>">
                <?= svg_icon((string) $social['platform']) ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e($siteName) ?><?= $university !== '' ? ' ' . e($university) : '' ?>.</span>
      <span>Seluruh hak cipta dilindungi.</span>
    </div>
  </div>
</footer>
