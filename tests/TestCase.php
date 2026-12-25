<?php

namespace audunru\LocalBackdoor\Tests;

use audunru\LocalBackdoor\LocalBackdoorServiceProvider;
use Illuminate\Foundation\Auth\User;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected string $environment = 'local';

    protected function getPackageProviders($app): array
    {
        // Testbench sets "testing" before this, and registers the providers after it
        $app->detectEnvironment(fn () => $this->environment);

        return [LocalBackdoorServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.debug', env('APP_DEBUG') === 'true');
        $app['config']->set('app.key', substr(str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyz', 5)), 0, 32));
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('database.default', 'testing');
    }
}
