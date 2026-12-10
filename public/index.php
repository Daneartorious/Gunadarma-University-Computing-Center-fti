<?php
declare(strict_types=1);

$rootDir = dirname(__DIR__);

// Izinkan PHP built-in server menyajikan aset statis secara langsung
if (PHP_SAPI === 'cli-server') {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $staticFile = __DIR__ . $reqPath;
    if ($reqPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

require_once $rootDir . '/core/helpers.php';
require_once $rootDir . '/core/Config.php';
require_once $rootDir . '/core/Content.php';
require_once $rootDir . '/core/Router.php';

$config = new Config($rootDir . '/config/site.php');
$content = new Content($rootDir . '/content');
$router = new Router();

$render = static function (
    string $pageTemplate,
    array $vars = [],
    string $pageTitle = '',
    string $pageDescription = '',
    string $canonicalPath = '/'
) use ($rootDir, $config, $content): void {
    extract($vars, EXTR_SKIP);
    ob_start();
    require $rootDir . '/templates/pages/' . $pageTemplate . '.php';
    $viewContent = (string) ob_get_clean();

    require $rootDir . '/templates/layout.php';
};

$renderNotFound = static function () use ($render): void {
    http_response_code(404);
    $render('404', [], 'Halaman Tidak Ditemukan', '', '/404');
};

$router->setNotFound($renderNotFound);

// Beranda
$router->get('/', static function () use ($render): void {
    $render('home', [], '', '', '/');
});

// Fasilitas (Index & Detail)
$router->get('/fasilitas', static function () use ($render): void {
    $activeCategory = trim((string) ($_GET['kategori'] ?? ''));
    $currentPage = max(1, (int) ($_GET['page'] ?? 1));
    $render('facility-index', compact('activeCategory', 'currentPage'), 'Fasilitas', '', '/fasilitas');
});

$router->get('/fasilitas/{id}', static function (array $params) use ($content, $render, $renderNotFound): void {
    $item = $content->find('facilities', (string) ($params['id'] ?? ''));
    if ($item === null) {
        $renderNotFound();
        return;
    }
    $render(
        'facility-detail',
        ['item' => $item, 'relatedItems' => []],
        (string) ($item['title'] ?? 'Fasilitas'),
        (string) ($item['summary'] ?? ''),
        '/fasilitas/' . (string) ($item['id'] ?? '')
    );
});

// Staf Pengajar (Index & Detail)
$router->get('/staff', static function () use ($render): void {
    $activeCategory = trim((string) ($_GET['kategori'] ?? ''));
    $currentPage = max(1, (int) ($_GET['page'] ?? 1));
    $render('staff-index', compact('activeCategory', 'currentPage'), 'Staf Pengajar', '', '/staff');
});

$router->get('/staff/{id}', static function (array $params) use ($content, $render, $renderNotFound): void {
    $item = $content->find('staff', (string) ($params['id'] ?? ''));
    if ($item === null) {
        $renderNotFound();
        return;
    }
    $render(
        'staff-detail',
        ['item' => $item],
        (string) ($item['name'] ?? 'Staf Pengajar'),
        (string) ($item['summary'] ?? ''),
        '/staff/' . (string) ($item['id'] ?? '')
    );
});

// Berita (Index & Detail)
$router->get('/berita', static function () use ($render): void {
    $activeCategory = trim((string) ($_GET['kategori'] ?? ''));
    $currentPage = max(1, (int) ($_GET['page'] ?? 1));
    $render('news-index', compact('activeCategory', 'currentPage'), 'Berita & Kegiatan', '', '/berita');
});

$router->get('/berita/{id}', static function (array $params) use ($content, $render, $renderNotFound): void {
    $item = $content->find('news', (string) ($params['id'] ?? ''));
    if ($item === null) {
        $renderNotFound();
        return;
    }
    $render(
        'news-detail',
        ['item' => $item],
        (string) ($item['title'] ?? 'Berita'),
        (string) ($item['excerpt'] ?? ''),
        '/berita/' . (string) ($item['id'] ?? '')
    );
});

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/');
