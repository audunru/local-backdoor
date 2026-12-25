<?php

namespace audunru\LocalBackdoor\Tests\Feature;

use audunru\LocalBackdoor\Controllers\LocalBackdoorController;
use audunru\LocalBackdoor\Tests\TestCase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;

class OtherEnvironmentTest extends TestCase
{
    protected string $environment = 'production';

    #[DataProvider('environments')]
    public function test_the_route_is_not_registered_outside_local(string $environment): void
    {
        $this->environment = $environment;
        $this->refreshApplication();

        $this->assertSame($environment, $this->app->environment());
        $this->assertFalse(Route::has('local-backdoor'));
        $this->get('/local-backdoor')->assertNotFound();
    }

    public function test_the_controller_refuses_when_the_environment_is_not_local(): void
    {
        // A route cache that was made in the local environment
        Route::middleware('web')->get('/local-backdoor', LocalBackdoorController::class);

        $this->get('/local-backdoor')->assertNotFound();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function environments(): array
    {
        return [
            'production' => ['production'],
            'staging' => ['staging'],
            'testing' => ['testing'],
        ];
    }
}
