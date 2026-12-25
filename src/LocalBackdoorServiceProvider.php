<?php

namespace audunru\LocalBackdoor;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class LocalBackdoorServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package->name('local-backdoor');

        if ($this->app->environment('local')) {
            $package->hasRoute('local-backdoor');
        }
    }
}
