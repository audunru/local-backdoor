<?php

namespace audunru\LocalBackdoor\Controllers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LocalBackdoorController
{
    /**
     * Hard-coded, not read from config, so that no setting can open the backdoor on another host.
     */
    private const array HOSTS = ['localhost', '127.0.0.1', '[::1]'];

    public function __invoke(Request $request): RedirectResponse
    {
        // The service provider checks the environment too, but a route cache can come from another environment
        abort_unless(App::environment('local') && in_array($request->getHost(), self::HOSTS, true), 404);

        $user = $this->findUser($request->query('user', '1'));

        abort_if(is_null($user), 404);

        // The new user must not get the session data of the previous user, such as a confirmed password
        $request->session()->invalidate();
        Auth::login($user);

        $redirect = $request->query('redirect');

        return redirect()->to(is_string($redirect) ? $redirect : '/')->enforceSameOrigin(url('/'));
    }

    /**
     * Find a user by email address or id.
     */
    private function findUser(mixed $user): ?Authenticatable
    {
        if (! is_string($user)) {
            return null;
        }

        $provider = Auth::getProvider();

        return Str::contains($user, '@')
            ? $provider->retrieveByCredentials(['email' => $user])
            : $provider->retrieveById($user);
    }
}
