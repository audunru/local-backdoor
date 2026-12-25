# local-backdoor

Laravel package that logs in as any user without a password, only in the local environment.

## Namespace

`audunru\LocalBackdoor\`

## How it works

1. `LocalBackdoorServiceProvider` extends `Spatie\LaravelPackageTools\PackageServiceProvider`. `configurePackage()` registers `routes/local-backdoor.php` only when the environment is `local`
2. `GET /local-backdoor` runs `LocalBackdoorController` in the `web` middleware group
3. The controller gives a 404 when the environment is not `local`, when the host is not a local host, or when the user does not exist
4. `user` is an email address when it has an `@`, else an id. The default is `1`
5. The old session is invalidated before the login, so the new user gets no data from it
6. `redirect` goes through `enforceSameOrigin()`

## Testing

Tests use Orchestra Testbench (not a full Laravel app). `TestCase::$environment` sets the environment before the service provider is registered. `LocalBackdoorTest` runs in `local`, and `OtherEnvironmentTest` runs in the other environments, without a database.

## Conventions / Gotchas

- There is no config file, on purpose. The environment and the hosts are hard-coded, so that no setting can open the backdoor. Do not make them configurable.
- The README documents the URL and the safeguards. Update it when they change.
