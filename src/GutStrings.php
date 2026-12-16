<?php
declare(strict_types=1);
namespace GutLV;

final class GutStrings
{
    public static function isBlank(?string $v): bool { return $v === null || trim($v) === ''; }
    public static function isNonBlank(?string $v): bool { return !self::isBlank($v); }
    public static function isEmail(?string $v): bool { return $v !== null && filter_var(trim($v), FILTER_VALIDATE_EMAIL) !== false; }
    public static function startsWithAny(string $v, array $prefixes): bool {
        foreach ($prefixes as $p) if (str_starts_with($v, $p)) return true;
        return false;
    }
    public static function endsWithAny(string $v, array $suffixes): bool {
        foreach ($suffixes as $s) if (str_ends_with($v, $s)) return true;
        return false;
    }
    public static function capitalize(string $v): string { return $v === '' ? '' : strtoupper($v[0]) . substr($v, 1); }
    private static function words(string $v): array {
        $s = preg_replace('/([a-z0-9])([A-Z])/', '$1 $2', $v) ?? $v;
        return array_values(array_filter(preg_split('/[^a-zA-Z0-9]+/', $s) ?: [], fn($w) => $w !== ''));
    }
    public static function camelCase(string $v): string {
        $ws = self::words($v);
        if ($ws === []) return '';
        $out = strtolower($ws[0]);
        for ($i = 1; $i < count($ws); $i++) $out .= ucfirst(strtolower($ws[$i]));
        return $out;
    }
    public static function kebabCase(string $v): string { return implode('-', array_map('strtolower', self::words($v))); }
    public static function snakeCase(string $v): string { return implode('_', array_map('strtolower', self::words($v))); }
    public static function slugify(string $v): string { return self::kebabCase($v); }
    public static function truncate(string $v, int $maxLen, string $suffix = '...'): string {
        if ($maxLen < 0) throw new \InvalidArgumentException('maxLen must be >= 0');
        if (strlen($v) <= $maxLen) return $v;
        if ($maxLen <= strlen($suffix)) return substr($suffix, 0, $maxLen);
        return substr($v, 0, $maxLen - strlen($suffix)) . $suffix;
    }
}
