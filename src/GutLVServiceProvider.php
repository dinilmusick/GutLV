<?php

declare(strict_types=1);

namespace GutLV;

use Illuminate\Support\ServiceProvider;

final class GutLVServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IdGenerator::class, static fn (): IdGenerator => new IdGenerator());
    }

    public function boot(): void
    {
    }
}
