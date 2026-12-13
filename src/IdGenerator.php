<?php

declare(strict_types=1);

namespace GutLV;

use Illuminate\Support\Str;

final class IdGenerator
{
    public function ulid(): string
    {
        return (string) Str::ulid();
    }

    public function slug(string $value): string
    {
        return Str::slug($value);
    }
}
