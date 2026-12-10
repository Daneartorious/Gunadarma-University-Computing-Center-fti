<?php
declare(strict_types=1);

/**
 * Loader, filter, dan paginasi content collection berbasis JSON.
 * Melindungi pembacaan file dari path traversal.
 */
final class Content
{
    private string $baseDir;

    public function __construct(string $baseDir)
    {
        $this->baseDir = rtrim($baseDir, DIRECTORY_SEPARATOR . '/');
    }

    /**
     * Muat dokumen tunggal dari content/pages/{name}.json.
     *
     * @return array<string, mixed>
     */
    public function page(string $name): array
    {
        if (!$this->isSafeSlug($name)) {
            return [];
        }

        $path = $this->baseDir . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . $name . '.json';
        $decoded = $this->readJson($path);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Muat seluruh item dalam koleksi content/{name}/.
     * Mendukung format index.json (array of items) maupun file individual *.json.
     *
     * @return array<int, array<string, mixed>>
     */
    public function collection(string $name): array
    {
        if (!$this->isSafeSlug($name)) {
            return [];
        }

        $dir = $this->baseDir . DIRECTORY_SEPARATOR . $name;
        if (!is_dir($dir)) {
            return [];
        }

        $items = [];
        $indexFile = $dir . DIRECTORY_SEPARATOR . 'index.json';
        if (is_file($indexFile)) {
            $decoded = $this->readJson($indexFile);
            if (is_array($decoded)) {
                foreach ($decoded as $entry) {
                    if (is_array($entry)) {
                        $items[] = $entry;
                    }
                }
            }
        }

        $files = glob($dir . DIRECTORY_SEPARATOR . '*.json') ?: [];
        sort($files);
        foreach ($files as $file) {
            if (basename($file) === 'index.json') {
                continue;
            }
            $decoded = $this->readJson($file);
            if (is_array($decoded)) {
                // Jika file berisi associative array item tunggal
                if (isset($decoded['id']) || isset($decoded['title']) || isset($decoded['name'])) {
                    $items[] = $decoded;
                }
            }
        }

        return $items;
    }

    /**
     * Cari 1 item berdasarkan id dengan validasi slug yang ketat.
     *
     * @return array<string, mixed>|null
     */
    public function find(string $collection, string $id): ?array
    {
        if (!$this->isSafeSlug($collection) || !$this->isSafeSlug($id)) {
            return null;
        }

        foreach ($this->collection($collection) as $item) {
            if (isset($item['id']) && (string) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Ambil daftar kategori unik dari koleksi.
     *
     * @param array<int, array<string, mixed>> $items
     * @return array<int, string>
     */
    public function categories(array $items): array
    {
        $categories = [];
        foreach ($items as $item) {
            $cat = isset($item['category']) ? trim((string) $item['category']) : '';
            if ($cat !== '' && !in_array($cat, $categories, true)) {
                $categories[] = $cat;
            }
        }

        return $categories;
    }

    /**
     * Filter item berdasarkan kategori (case-insensitive).
     *
     * @param array<int, array<string, mixed>> $items
     * @return array<int, array<string, mixed>>
     */
    public function filterByCategory(array $items, ?string $category): array
    {
        $target = trim((string) $category);
        if ($target === '') {
            return $items;
        }

        return array_values(array_filter(
            $items,
            static fn(array $item): bool => isset($item['category'])
                && strcasecmp(trim((string) $item['category']), $target) === 0
        ));
    }

    /**
     * Paginasi array item.
     *
     * @param array<int, array<string, mixed>> $items
     * @return array{items: array<int, array<string, mixed>>, page: int, per_page: int, total: int, total_pages: int}
     */
    public function paginate(array $items, int $page = 1, int $perPage = 12): array
    {
        $perPage = max(1, $perPage);
        $total = count($items);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $currentPage = max(1, min($page, $totalPages));
        $offset = ($currentPage - 1) * $perPage;

        return [
            'items' => array_slice($items, $offset, $perPage),
            'page' => $currentPage,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }

    /**
     * Ambil item yang ditandai featured; jika tidak ada, ambil item terbaru.
     *
     * @param array<int, array<string, mixed>> $items
     * @return array<int, array<string, mixed>>
     */
    public function featuredOrLatest(array $items, int $limit, bool $sortByDateDesc = false): array
    {
        if ($sortByDateDesc) {
            usort($items, static function (array $a, array $b): int {
                return strcmp((string) ($b['date'] ?? ''), (string) ($a['date'] ?? ''));
            });
        }

        $featured = array_values(array_filter(
            $items,
            static fn(array $item): bool => !empty($item['featured'])
        ));

        $source = count($featured) > 0 ? $featured : $items;
        return array_slice($source, 0, max(1, $limit));
    }

    private function isSafeSlug(string $value): bool
    {
        return (bool) preg_match('/^[a-zA-Z0-9_-]+$/', $value);
    }

    /**
     * @return mixed
     */
    private function readJson(string $path): mixed
    {
        if (!is_file($path)) {
            return null;
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return null;
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        return $decoded;
    }
}
