<?php

namespace act-training\LaravelVersions;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use act-training\LaravelVersions\Commands\LaravelVersionsCommand;

class LaravelVersionsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-versions')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_laravel_versions_table')
            ->hasCommand(LaravelVersionsCommand::class);
    }
}
