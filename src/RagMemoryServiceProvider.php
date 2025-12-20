<?php

declare(strict_types=1);

namespace Akira\RagMemory;

use Akira\RagMemory\Commands\RagMemoryCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class RagMemoryServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-rag-memory')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_laravel_rag_memory_table')
            ->hasCommand(RagMemoryCommand::class);
    }
}
