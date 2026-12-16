<?php
declare(strict_types=1);
namespace GutLV;

final class Semver
{
    public function __construct(public readonly int $major, public readonly int $minor, public readonly int $patch) {}
    public static function parse(string $raw): self {
        $clean = explode('-', ltrim($raw, 'v'))[0];
        $p = explode('.', $clean);
        if (count($p) !== 3) throw new \InvalidArgumentException("invalid semver: $raw");
        return new self((int) $p[0], (int) $p[1], (int) $p[2]);
    }
    public function compare(self $other): int { return [$this->major, $this->minor, $this->patch] <=> [$other->major, $other->minor, $other->patch]; }
    public function __toString(): string { return "{$this->major}.{$this->minor}.{$this->patch}"; }
}
