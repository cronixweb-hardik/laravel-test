# Repository Guidelines

## Project Structure & Module Organization
Laravel application code lives in `app/` (HTTP controllers, domain services, jobs). Routes are grouped under `routes/web.php` and `routes/api.php`. Frontend modules and Blade templates reside in `resources/js` and `resources/views`; built assets publish to `public/`. Database migrations, seeders, and factories sit in `database/`, while shared configuration stays inside `config/`. `tests/Feature` and `tests/Unit` hold PHPUnit suites; reuse factories from `database/factories` to share setup.

## Build, Test, and Development Commands
Bootstrap locally with `composer install` and `npm install`. Use `composer dev` to launch the PHP server, queue listener, log tail, and Vite together; `php artisan serve` and `npm run dev` are available individually when debugging. Build production bundles through `npm run build`. Run automated checks with `php artisan test` (also aliased by `composer test`, which clears cached config first). Apply migrations via `php artisan migrate --force` in CI before seeding data.

## Coding Style & Naming Conventions
Adhere to PSR-12 with four-space indentation and trailing commas where Laravel expects them. Format PHP via `./vendor/bin/pint`; let Tailwind utility classes and ES module imports drive naming in the frontend. Controllers, events, and jobs keep the conventional suffixes (`UserController`, `SendInvoiceEmail`). Vue or React components in `resources/js` should be PascalCase, while helper modules remain camelCase.

## Testing Guidelines
Structure new tests under `tests/Feature` for HTTP flows and `tests/Unit` for pure services. Name classes after the behavior (`InvoiceCreationTest`) and individual methods as `test_can_create_invoice`. Leverage `RefreshDatabase` and model factories to isolate state. Aim for coverage on new endpoints, validation rules, and background jobs; document unusual setup steps inline.

## Commit & Pull Request Guidelines
Keep commit subjects short, imperative, and lowercase, mirroring history (`disable model events by default`). Reference issues using the `(#1234)` pattern where needed. Each pull request should explain intent, highlight risky changes or rollout steps, attach screenshots or API samples for UX tweaks, and link the tracking issue. Confirm `php artisan test` and `npm run build` succeed before requesting review.

## Environment & Security
Do not commit `.env` or generated keys; duplicate `.env.example` and adjust locally. Rotate the application key with `php artisan key:generate` when provisioning new environments. Review dependency bumps before merging and clear caches (`php artisan config:clear`) if configuration drift appears.
