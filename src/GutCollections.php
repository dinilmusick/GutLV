<?php
declare(strict_types=1);
namespace GutLV;

final class GutCollections
{
    public static function compact(array $items): array { return array_values(array_filter($items, fn($x) => $x !== null && $x !== '' && $x !== false)); }
    public static function unique(array $items): array { return array_values(array_unique($items, SORT_REGULAR)); }
    public static function chunk(array $items, int $size): array {
        if ($size <= 0) throw new \InvalidArgumentException('size must be > 0');
        return array_chunk(array_values($items), $size);
    }
    public static function last(array $items): mixed { return $items === [] ? null : $items[array_key_last($items)]; }
    public static function pick(array $obj, array $keys): array { return array_intersect_key($obj, array_flip($keys)); }
    public static function omit(array $obj, array $keys): array { return array_diff_key($obj, array_flip($keys)); }
    public static function clamp(float $v, float $min, float $max): float {
        if ($min > $max) throw new \InvalidArgumentException('min > max');
        return max($min, min($max, $v));
    }
    public static function inRange(float $v, float $min, float $max): bool { return $v >= $min && $v <= $max; }
    public static function roundTo(float $v, int $decimals = 0): float { return round($v, $decimals); }
    public static function sum(array $nums): float { return (float) array_sum($nums); }
}
