<?php
declare(strict_types=1);

/**
 * Escape string untuk output HTML yang aman.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Sanitasi HTML terbatas untuk body artikel/fasilitas.
 * Hanya mengizinkan tag artikel dasar dan membersihkan atribut berbahaya.
 */
function sanitize_html(?string $html): string
{
    if ($html === null || trim($html) === '') {
        return '';
    }

    $allowedTags = '<p><br><strong><em><b><i><ul><ol><li><a><h2><h3><h4><blockquote>';
    $clean = strip_tags($html, $allowedTags);

    // Hapus event handler on* dan skema javascript: / data:
    $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
    $clean = preg_replace('/(href)\s*=\s*(["\'])\s*(?:javascript|data|vbscript):[^"\']*\2/i', '$1="#"', $clean) ?? '';

    return $clean;
}

/**
 * Bangun URL aset relatif terhadap root public.
 */
function asset(string $path): string
{
    $trimmed = '/' . ltrim($path, '/');
    return $trimmed;
}

/**
 * Bangun URL aplikasi.
 */
function url(string $path = '/'): string
{
    if ($path === '' || $path === '/') {
        return '/';
    }

    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:')) {
        return $path;
    }

    if (str_starts_with($path, '#')) {
        return '/' . $path;
    }

    return '/' . ltrim($path, '/');
}

/**
 * Format tanggal ISO (YYYY-MM-DD) menjadi format lokal Indonesia.
 */
function format_date_id(string $isoDate): string
{
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $timestamp = strtotime($isoDate);
    if ($timestamp === false) {
        return $isoDate;
    }

    $day = (int) date('j', $timestamp);
    $month = $months[(int) date('n', $timestamp)] ?? date('F', $timestamp);
    $year = date('Y', $timestamp);

    return sprintf('%d %s %s', $day, $month, $year);
}

/**
 * Ambil 2 huruf inisial nama dengan mengabaikan gelar akademik depan & belakang.
 */
function person_initials(string $fullName): string
{
    // Hapus gelar belakang setelah koma pertama
    $base = explode(',', $fullName)[0];
    $parts = preg_split('/\s+/', trim($base)) ?: [];

    $prefixes = [
        'prof', 'dr', 'ir', 'ing', 'h', 'hj', 'drs', 'dra', 'kh', 'ust',
    ];

    $filtered = [];
    foreach ($parts as $part) {
        $normalized = strtolower(rtrim($part, '.'));
        if ($normalized === '' || in_array($normalized, $prefixes, true)) {
            continue;
        }
        $filtered[] = $part;
    }

    if (count($filtered) === 0) {
        $clean = preg_replace('/[^a-zA-Z]/', '', $base) ?? '';
        return strtoupper(substr($clean, 0, 2)) ?: 'NA';
    }

    if (count($filtered) === 1) {
        return strtoupper(substr($filtered[0], 0, 2));
    }

    return strtoupper(substr($filtered[0], 0, 1) . substr($filtered[1], 0, 1));
}

/**
 * Kembalikan ikon SVG inline yang bersih dan bebas dependensi.
 */
function svg_icon(string $name, string $class = ''): string
{
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    $baseAttr = 'xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"' . $cls;

    $icons = [
        'cpu' => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>',
        'factory' => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1M12 18h1M7 18h1"/>',
        'code' => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/><line x1="14" y1="4" x2="10" y2="20"/>',
        'cog' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>',
        'leaf' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'building' => '<rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'book' => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
        'award' => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
        'globe' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'map-pin' => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'arrow-right' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'arrow-left' => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
        'share' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>',
        'menu' => '<line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="18" x2="20" y2="18"/>',
        'x' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'check' => '<polyline points="20 6 9 17 4 12"/>',
        'calendar' => '<rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        'twitter' => '<path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/>',
        'youtube' => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3v6Z"/>',
        'info' => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
        'external-link' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
        'chevron-down' => '<polyline points="6 9 12 15 18 9"/>',
        'star' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" fill="currentColor" stroke="none"/>',
    ];

    $body = $icons[$name] ?? $icons['book'];
    return "<svg {$baseAttr}>{$body}</svg>";
}

/**
 * Placeholder SVG netral untuk gambar yang belum tersedia.
 */
function placeholder_svg(string $label = '', string $ratio = '16:9'): string
{
    $dimensions = match ($ratio) {
        '16:10' => [800, 500],
        '4:5' => [400, 500],
        '1:1' => [400, 400],
        default => [800, 450],
    };

    [$w, $h] = $dimensions;
    $textHtml = $label !== ''
        ? '<text x="50%" y="66%" text-anchor="middle" fill="currentColor" font-family="system-ui, sans-serif" font-size="22" font-weight="600" opacity="0.72">' . e($label) . '</text>'
        : '';

    return sprintf(
        '<svg class="placeholder-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" role="img" aria-label="%s">'
        . '<defs><pattern id="grid-%s" width="32" height="32" patternUnits="userSpaceOnUse"><path d="M 32 0 L 0 0 0 32" fill="none" stroke="currentColor" stroke-width="0.6" opacity="0.12"/></pattern></defs>'
        . '<rect width="100%%" height="100%%" fill="var(--color-surface-2)"/>'
        . '<rect width="100%%" height="100%%" fill="url(#grid-%s)"/>'
        . '<g transform="translate(%d,%d)" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" opacity="0.45">'
        . '<rect x="-24" y="-20" width="48" height="36" rx="6"/>'
        . '<circle cx="-9" cy="-6" r="4"/>'
        . '<path d="m24 8-12-11-18 17"/>'
        . '</g>%s</svg>',
        $w,
        $h,
        e($label !== '' ? $label : 'Ilustrasi'),
        e(str_replace(':', '-', $ratio)),
        e(str_replace(':', '-', $ratio)),
        (int) ($w / 2),
        (int) ($h / 2) - ($label !== '' ? 16 : 0),
        $textHtml
    );
}
