<?php

namespace audunru\LocalBackdoor\Tests\Feature;

use audunru\LocalBackdoor\Tests\TestCase;
use Illuminate\Foundation\Auth\User;
use PHPUnit\Framework\Attributes\DataProvider;

class LocalBackdoorTest extends TestCase
{
    private User $first;

    private User $second;

    protected function setUp(): void
    {
        parent::setUp();

        $this->first = $this->createUser('first@example.com');
        $this->second = $this->createUser('second@example.com');
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadLaravelMigrations();
    }

    public function test_it_logs_in_user_1_by_default(): void
    {
        $this->get('/local-backdoor')->assertRedirect('/');

        $this->assertAuthenticatedAs($this->first);
    }

    public function test_it_logs_in_by_id(): void
    {
        $this->get('/local-backdoor?user=2')->assertRedirect('/');

        $this->assertAuthenticatedAs($this->second);
    }

    public function test_it_logs_in_by_email(): void
    {
        $this->get('/local-backdoor?user=second@example.com')->assertRedirect('/');

        $this->assertAuthenticatedAs($this->second);
    }

    public function test_it_switches_user_when_already_logged_in(): void
    {
        $this->get('/local-backdoor?user=1');
        $this->get('/local-backdoor?user=2');

        $this->assertAuthenticatedAs($this->second);
    }

    public function test_it_clears_the_session_of_the_previous_user(): void
    {
        $this->withSession(['auth.password_confirmed_at' => 1])
            ->get('/local-backdoor?user=2')
            ->assertSessionMissing('auth.password_confirmed_at');

        $this->assertAuthenticatedAs($this->second);
    }

    public function test_it_redirects_to_a_path_with_a_query_string(): void
    {
        $this->get('/local-backdoor?redirect='.urlencode('/products/list?page=2&sort=name'))
            ->assertRedirect('/products/list?page=2&sort=name');
    }

    #[DataProvider('otherHosts')]
    public function test_it_does_not_redirect_to_another_host(string $redirect): void
    {
        $location = $this->get('/local-backdoor?redirect='.urlencode($redirect))->headers->get('Location');

        $this->assertMatchesRegularExpression('#^http://localhost(/|$)#', (string) $location);
    }

    #[DataProvider('unknownUsers')]
    public function test_an_unknown_user_gives_404(string $query): void
    {
        $this->get('/local-backdoor?'.$query)->assertNotFound();

        $this->assertGuest();
    }

    #[DataProvider('allowedHosts')]
    public function test_a_local_host_is_allowed(string $host): void
    {
        $this->get("https://$host/local-backdoor")->assertRedirect("https://$host");

        $this->assertAuthenticatedAs($this->first);
    }

    #[DataProvider('forbiddenHosts')]
    public function test_another_host_gives_404(string $host): void
    {
        $this->get("https://$host/local-backdoor")->assertNotFound();

        $this->assertGuest();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function otherHosts(): array
    {
        return [
            'protocol-relative' => ['//evil.example'],
            'absolute' => ['https://evil.example'],
            'backslash' => ['/\evil.example'],
            'user info' => ['http://localhost\@evil.example'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unknownUsers(): array
    {
        return [
            'id' => ['user=999'],
            'email' => ['user=nobody@example.com'],
            'array' => ['user[]=1'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function allowedHosts(): array
    {
        return [
            'localhost' => ['localhost'],
            'localhost with a port' => ['localhost:8101'],
            'IPv4' => ['127.0.0.1'],
            'IPv6' => ['[::1]'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function forbiddenHosts(): array
    {
        return [
            'another domain' => ['example.com'],
            'localhost as a subdomain' => ['localhost.example.com'],
        ];
    }

    private function createUser(string $email): User
    {
        return User::forceCreate(['name' => 'Test User', 'email' => $email, 'password' => 'secret']);
    }
}
