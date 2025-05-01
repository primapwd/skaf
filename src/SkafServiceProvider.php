<?php

namespace Primapwd\Skaf;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Primapwd\Skaf\Commands\SkafCommand;

class SkafServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('skaf')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_skaf_table')
            ->hasCommand(SkafCommand::class);
    }
}
