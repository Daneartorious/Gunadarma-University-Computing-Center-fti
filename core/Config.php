<?php
declare(strict_types=1);

/**
 * Mengelola akses konfigurasi situs berbasis dot-notation.
 */
final class Config
{
    /** @var array<string, mixed> */
    private array $data;

    public function __construct(string $configPath)
    {
        if (!is_file($configPath)) {
            $this->data = [];
            return;
        }

        $loaded = require $configPath;
        $this->data = is_array($loaded) ? $loaded : [];
    }

    /**
     * Ambil nilai konfigurasi menggunakan key bertitik, mis. 'identity.name'.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $current = $this->data;

        foreach ($segments as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return $default;
            }
            $current = $current[$segment];
        }

        return $current;
    }

    /**
     * Kembalikan seluruh array konfigurasi.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->data;
    }
}
