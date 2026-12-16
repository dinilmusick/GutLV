<?php
declare(strict_types=1);
namespace GutLV;

final class MemoryStorage
{
    private array $objects = [];
    public function put(string $key, string $data): string {
        $norm = GutUrls::normalizeStoragePath($key);
        $this->objects[$norm] = $data;
        return $norm;
    }
    public function get(string $key): ?string { return $this->objects[GutUrls::normalizeStoragePath($key)] ?? null; }
    public function delete(string $key): bool {
        $norm = GutUrls::normalizeStoragePath($key);
        if (!array_key_exists($norm, $this->objects)) return false;
        unset($this->objects[$norm]);
        return true;
    }
}
