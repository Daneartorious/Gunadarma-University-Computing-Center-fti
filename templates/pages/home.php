<?php
declare(strict_types=1);

/** @var Config $config */
/** @var Content $content */

$sections = (array) $config->get('home_sections', []);
$sectionDir = __DIR__ . '/../sections';

foreach ($sections as $section) {
    $safe = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $section) ?? '';
    if ($safe === '') {
        continue;
    }
    $file = $sectionDir . '/' . $safe . '.php';
    if (is_file($file)) {
        require $file;
    }
}
