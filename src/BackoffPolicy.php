<?php
declare(strict_types=1);
namespace GutLV;

final class BackoffPolicy
{
    public function __construct(public readonly int $baseMs = 100, public readonly int $maxMs = 10000, public readonly float $multiplier = 2.0) {}
    public function delayForAttempt(int $attempt): int {
        if ($attempt < 0) throw new \InvalidArgumentException('attempt < 0');
        return min($this->maxMs, (int) round($this->baseMs * ($this->multiplier ** $attempt)));
    }
}
