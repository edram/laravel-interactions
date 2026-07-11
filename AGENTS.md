# Repository Guidelines

## Project Structure & Module Organization

This repository contains the `edram/laravel-interactions` package.

- `src/` contains the interaction model, actor and target concerns, events, and service provider.
- `config/laravel-interactions.php` contains publishable package configuration.
- `database/migrations/` stores the publishable interactions migration.
- `skills/laravel-interactions/` contains the installable AI usage skill for package consumers.
- `tests/` contains Pest tests backed by Orchestra Testbench.
- `.github/workflows/` defines CI for tests, static analysis, and formatting.

## Build, Test, and Development Commands

Run these from the repository root:

```bash
composer install
composer prepare
composer test
composer analyse
composer format
composer validate --strict
```

- `composer prepare` runs Testbench package discovery.
- `composer test` runs the Pest test suite.
- `composer analyse` runs PHPStan/Larastan.
- `composer format` runs Laravel Pint.
- `composer validate --strict` validates `composer.json`.

## Coding Style & Naming Conventions

When writing or editing code, use the `coding` and `tdd` skills.

Follow Laravel PHP style conventions with 4-space indentation. Use typed methods and properties where practical. Package classes live under `Edram\LaravelInteractions`.

Naming patterns:

- Service provider: `LaravelInteractionsServiceProvider`
- Actor concern: `Concerns\Interacts`
- Target concern: `Concerns\Interactable`
- Interaction model: `Models\Interaction`
- Config key and publish tags: `laravel-interactions`
- Database table: `interactions`

## AI Skill Usage & Maintenance

Package consumers install the usage skill with `npx skills@latest add edram/laravel-interactions`; its source lives in `skills/laravel-interactions/`.

Any public API, configuration, or behavior change must update the relevant tests, `README.md`, and consumer skill, bump the skill version, then verify it with `npx --yes skills@latest add . --list`.

## Testing Guidelines

Use Pest for tests and Orchestra Testbench for Laravel integration behavior. Add or update tests when changing interaction persistence, concerns, events, relationships, config, or migrations.

Prefer behavior-focused test names:

```php
it('creates a polymorphic custom interaction', function () {
    //
});
```

Run `composer test` and `composer analyse` before opening a pull request.

## Commit & Pull Request Guidelines

When committing code, use the `git-commit-convention` skill.

Pull requests should include:

- A concise summary of the change.
- Any related issue or motivation.
- Notes about public API, config, model, or migration changes.
- Confirmation that `composer test`, `composer analyse`, and `composer format` pass.

## Security & Configuration Tips

Do not commit local secrets, tokens, or generated credentials. Keep `composer.lock` only if this repository is used as an application-style template; omit it for normal published package releases if desired.
