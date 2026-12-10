<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */
/** @var string $pageTitle */
/** @var string $pageDescription */
/** @var string $canonicalPath */
/** @var string $viewContent */

$lang = (string) $config->get('identity.language', 'id');
$siteName = (string) $config->get('identity.name', 'Fakultas');
$university = (string) $config->get('identity.university', '');
$fullSiteName = trim($siteName . ($university !== '' ? ' — ' . $university : ''));

$title = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | ' . $fullSiteName
    : $fullSiteName;
$description = isset($pageDescription) && $pageDescription !== ''
    ? $pageDescription
    : (string) $config->get('identity.description', '');
$favicon = (string) $config->get('identity.favicon', '');

$theme = (array) $config->get('theme', []);
$sanitizeCssVal = static fn(string $v): string => str_replace(['<', '>', ';', '{', '}'], '', $v);
$themeVars = [
    '--color-primary'      => $sanitizeCssVal((string) ($theme['primary'] ?? '#1b2a4a')),
    '--color-ink'          => $sanitizeCssVal((string) ($theme['text'] ?? '#14213d')),
    '--color-secondary'    => $sanitizeCssVal((string) ($theme['secondary'] ?? '#253b65')),
    '--color-accent'       => $sanitizeCssVal((string) ($theme['accent'] ?? '#2563a9')),
    '--color-highlight'    => $sanitizeCssVal((string) ($theme['highlight'] ?? '#facc15')),
    '--color-surface'      => $sanitizeCssVal((string) ($theme['surface'] ?? '#f8fafc')),
    '--color-surface-2'    => $sanitizeCssVal((string) ($theme['surface_2'] ?? '#eef2f7')),
    '--color-muted'        => $sanitizeCssVal((string) ($theme['text_muted'] ?? '#64748b')),
    '--color-border'       => $sanitizeCssVal((string) ($theme['border'] ?? '#e2e8f0')),
    '--radius'             => $sanitizeCssVal((string) ($theme['radius'] ?? '12px')),
    '--font-family'        => $sanitizeCssVal((string) ($theme['font_family'] ?? "'Plus Jakarta Sans', system-ui, sans-serif")),
];

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$canonicalUrl = $scheme . '://' . $host . url($canonicalPath ?? '/');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <?php if ($description !== ''): ?>
    <meta name="description" content="<?= e($description) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
  <?php endif; ?>
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($canonicalUrl) ?>">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">
  <?php if ($favicon !== ''): ?>
    <link rel="icon" href="<?= e(asset($favicon)) ?>">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('/assets/css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('/assets/css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('/assets/css/components.css')) ?>">
  <style>
    :root {
      <?php foreach ($themeVars as $var => $val): ?>
      <?= $var ?>: <?= $val ?>;
      <?php endforeach; ?>
    }
  </style>
</head>
<body>
  <a class="skip-link" href="#main-content">Lewati ke konten</a>

  <?php require __DIR__ . '/header.php'; ?>

  <main id="main-content" tabindex="-1">
    <?= $viewContent ?>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>

  <script src="<?= e(asset('/assets/js/main.js')) ?>" defer></script>
</body>
</html>
