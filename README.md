# Log in as any user in your local Laravel app

[![Build Status](https://github.com/audunru/local-backdoor/actions/workflows/validate.yml/badge.svg)](https://github.com/audunru/local-backdoor/actions/workflows/validate.yml)
[![Coverage Status](https://coveralls.io/repos/github/audunru/local-backdoor/badge.svg?branch=main)](https://coveralls.io/github/audunru/local-backdoor?branch=main)

Open a URL and be logged in, without a password. This is useful when you run the same app on several local ports, for example one for each git worktree, and each one needs its own login.

## Requirements

- PHP 8.4+
- Laravel 13+

## Installation

Install it as a dev dependency, so that the code is not on your servers (`composer install --no-dev`):

```bash
composer require --dev audunru/local-backdoor
```

The service provider is auto-discovered. There is nothing to configure.

## Usage

| URL | Result |
|---|---|
| `/local-backdoor` | Logs in the user with id 1 and goes to `/` |
| `/local-backdoor?user=2` | Logs in the user with id 2 |
| `/local-backdoor?user=jane@example.com` | Logs in the user with this email address |
| `/local-backdoor?user=2&redirect=/products/list` | Logs in and goes to `/products/list` |

URL-encode `redirect` when the path has its own query string. A `redirect` with a space in it goes to `/`. An unknown user gives a 404. If you are already logged in, you switch to the new user, with a new session.

The package uses the default guard and its user provider. The guard must keep the login in a session.

## Safeguards

- The route exists only when `APP_ENV` is `local`. The controller checks the environment again, in case a cached route file comes from another environment.
- The host in the request must be `localhost`, `127.0.0.1` or `[::1]`.
- `redirect` cannot go to another host.
- The environment and the hosts are hard-coded, so no setting can open the backdoor somewhere else.

The client chooses the host in the request. If your app listens on all network interfaces, another machine on your network can send `localhost` as the host and log in. Publish the port on `127.0.0.1` only, or use only throwaway data.
