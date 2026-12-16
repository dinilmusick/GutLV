<?php
declare(strict_types=1);
namespace GutLV;

final class GutUrls
{
    public static function normalizeStoragePath(string $raw): string {
        $cleaned = trim(str_replace('\\', '/', $raw));
        if ($cleaned === '') throw new \InvalidArgumentException('empty storage path');
        $parts = [];
        foreach (explode('/', $cleaned) as $seg) {
            if ($seg === '' || $seg === '.') continue;
            if ($seg === '..') {
                if ($parts === []) throw new \InvalidArgumentException("unsafe storage path: $raw");
                array_pop($parts);
            } else {
                $parts[] = $seg;
            }
        }
        if ($parts === []) throw new \InvalidArgumentException("unsafe storage path: $raw");
        return implode('/', $parts);
    }
    public static function encodeSafePathSegments(string $raw): string {
        return implode('/', array_map('rawurlencode', explode('/', self::normalizeStoragePath($raw))));
    }
    public static function isUrl(string $value): bool {
        $p = parse_url($value);
        return is_array($p) && in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true) && !empty($p['host']);
    }
    public static function joinUrl(string $base, string ...$parts): string {
        $res = rtrim($base, '/');
        foreach ($parts as $pt) {
            $t = trim($pt, '/');
            if ($t !== '') $res .= '/' . $t;
        }
        return $res;
    }
    public static function resolveTrustedApiUrl(string $baseUrl, string $path, ?array $allowedHosts = null): string {
        if (!self::isUrl($baseUrl)) throw new \InvalidArgumentException('invalid baseUrl');
        $host = parse_url($baseUrl, PHP_URL_HOST);
        if ($allowedHosts !== null && !in_array($host, $allowedHosts, true)) {
            throw new \InvalidArgumentException("untrusted host: $host");
        }
        return self::joinUrl($baseUrl, $path);
    }
}
