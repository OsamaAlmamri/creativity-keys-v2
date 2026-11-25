# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Creativity Keys (مفتاح الإبداع) v2: an Arabic, RTL marketing site plus a custom admin panel for a key-cutting and locksmith business in Jeddah. It is a server-rendered Laravel 13 app (Blade + Tailwind v4 via Vite). There is no SPA, no API layer, and no admin package such as Filament or Nova. This is a rewrite of a v1 site, and `routes/web.php` keeps 301 redirects for the v1 URLs (`/blog`, `/article/{slug}`, `/category/*`, and so on) to preserve SEO. Don't remove them.

User-facing strings, validation messages, and many code comments are in Arabic. Keep new UI copy in Arabic and keep layouts `dir="rtl"`.

## Commands

```bash
composer setup            # first-time install: deps, .env, key, migrate, npm build
composer dev              # runs `php artisan dev` (server + vite + logs)
npm run build             # production asset build (needed if Vite manifest errors appear)
composer test             # config:clear + full test suite
php artisan test --compact tests/Feature/ThemeManagementTest.php
php artisan test --compact --filter=test_method_name
vendor/bin/pint --dirty --format agent
php artisan db:seed       # seeders populate services, articles, reviews, gallery, settings
```

Local DB is SQLite (`database/database.sqlite`). Tests use in-memory SQLite and the array cache (see `phpunit.xml`). Production uses MySQL.

## Architecture

### Settings drive almost all content
`App\Models\Setting` is a key/value table (`key`, `value`, `group`, `label`, `type`). `Setting::get()` caches each key forever under `setting_{key}`, and `Setting::set()` clears that key. Always write through `Setting::set()`. Direct `update()`/`create()` on the model leaves stale cached values. Phone numbers, city name, SEO meta, social links, map coordinates, trust stats, and theme options all live here, and `SettingSeeder` provides the defaults.

Public controllers (`HomeController`, `ServiceController`, `ArticleController`) pass `$settings = Setting::all()->pluck('value', 'key')` to views, and Blade reads `$settings['key'] ?? 'fallback'`. Layouts and partials also call `\App\Models\Setting::get()` directly.

The admin settings UI is split into tabs defined in `Admin\SettingController::TABS`. Each tab has a Blade component in `resources/views/components/admin/settings/*-tab.blade.php`, and `routes/web.php` derives the allowed tab names from `array_keys(SettingController::TABS)`. Adding a tab means updating `TABS` and adding its component.

### Runtime theming (brand color via the `amber-*` utilities)
`App\Services\ThemeService` resolves the active palette (a preset or a custom hex with generated 300–700 shades), font, and radius from settings. `resources/views/partials/theme-styles.blade.php` emits these as CSS variables (`--brand-300..700`, `--brand-rgb`, `--brand-font`). In `resources/css/app.css`, the `@theme` block remaps Tailwind's `amber-*` (and `yellow-300..500`) colors to those variables. **Use `amber-*` utilities to mean "brand color"**: they follow whatever theme the admin picks. Dark mode is class-based (`@custom-variant dark`), and the default mode and the visitor toggle are settings too. Only the selected Google Font family is loaded.

### Domain models
- `Service` belongs to `ServiceCategory` and has many `ServiceFeature`, `ServiceFaq`, and `ServicePricingTier` records (each ordered by `sort_order`). Services and articles are routed publicly by `slug`.
- `Article`, `GalleryItem`, `Review`, and `ContactMessage` are standalone. Public queries filter on `is_active` / `is_published` / `is_approved` and order by `sort_order`.
- `AppServiceProvider` attaches a view composer to `partials.seo` that supplies the review count and average rating for JSON-LD schema (with hardcoded fallbacks).
- SEO matters for this site: `partials/seo.blade.php`, `SitemapController` (`/sitemap.xml`), and JSON-LD in `ServiceController` are covered by `SeoOptimizationTest` and `ServiceDetailsAndSeoTest`.

### Admin panel
Everything under `/admin` uses `admin.*` route names and the controllers in `App\Http\Controllers\Admin`, with session auth (`Admin\AuthController`). The `admin` middleware alias (`EnsureUserIsAdmin`) requires an authenticated, `is_active` user. `admin:admin` additionally requires `role === 'admin'` (user management only). Roles are a plain string column on `users` (`admin`, `manager`, ...). Uploads go to the `public` disk and are stored as `Storage::url()` paths.

### Admin UI conventions
- Admin pages load their own bundle (`resources/js/admin.js` + `resources/css/admin.css`, Alpine.js with the focus and sort plugins). Don't add inline `<script>` or `onclick=` to admin views; register an `Alpine.data(...)` factory in `admin.js` instead.
- Colors come from design tokens (public site and admin): `bg-canvas`, `bg-surface`, `bg-surface-raised`, `bg-surface-hover`, `border-line`, `border-line-strong`, `text-ink`, `text-ink-muted`, `text-ink-subtle` and `text-accent` (readable brand text). Values (`--ui-*`, dark default + `html.theme-light`) live in `resources/css/tokens.css`. There is no light-mode override layer any more, so never use `slate-*`/`text-white` for surfaces or text; the only `slate-950/NN` left are dark overlays on photos and dialog backdrops. On brand backgrounds use `bg-brand`/`bg-brand-primary` with `text-on-brand` (white or near-black, computed from the brand colour by `ThemeService::readableTextOn`); use `bg-brand`/`border-brand` (real Tailwind colours) for variants such as `hover:`/`aria-pressed:`. Card corners: `rounded-card` / `rounded-tile` (follow the theme radius setting).
- Public site building blocks: `$site` (`App\Support\SiteInfo`) for phone/WhatsApp links, city, arrival time, working hours (never hand-build `tel:`/`wa.me` links); `x-icon`, `x-section-header`, `x-cta-buttons`, `x-breadcrumbs` (emits BreadcrumbList), `x-star-rating`, `x-store-image` (responsive /images/store photos), `x-field-error`; header/footer/contact bar/toast in `partials/site/*` sharing `$navItems` from `layouts/app`. Page JS lives in `resources/js/public/*` (no inline scripts, no Alpine on the public site).
- The shell is `admin/layouts/app` + `admin/partials/sidebar` (shared by desktop and mobile). The top bar has quick add, notifications, account menu and the Ctrl+K command palette (`admin/partials/command-palette`, backed by `GlobalSearchController`). Add new admin pages to the sidebar, to the palette's page list, and to `AdminPagesRenderTest`.
- Build pages from the anonymous components in `resources/views/components/admin/`: `page-header`, `card`, `button`, `icon-button` (requires `label`), `icon`, `table` (give each `<td>` a `data-label` so it becomes a card on phones), `empty-state`, `filter-pill`, `modal`, `alert`, `crumb`, and `form.input|textarea|select|file-input|checkbox` (they render the field's own error, repopulate `old()`, and link label/error via aria attributes).
- Pages that pair an inline "add" form with an "edit" modal validate the modal with `validateWithBag('edit')` (or `'create'`), the form posts a hidden `_bag` (and `_edit_id`), and the components receive `bag="edit"`. That keeps old input and errors with the form that was submitted and lets the modal reopen via `:open-on-load`.
- Flash `success` / `error` / `info` messages render as toasts. Every DELETE form (or `.confirm-delete-form`) goes through the global confirm dialog configured with `data-confirm-*` attributes. Add `data-unsaved-warning` to long edit forms.
- `tests/Feature/AdminPagesRenderTest.php` renders every admin page; add new admin pages to its data provider.
- Validation lives in `app/Http/Requests/Admin/*` (base `AdminFormRequest` picks the `create`/`edit` error bag). The app runs in the Arabic locale (`lang/ar`), so plain rules already produce Arabic messages.
- Uploads go through `App\Services\ImageUploadService` (WebP + resize, deletes replaced files, never touches `/images/...`). Article bodies go through `App\Support\ArticleContent` (sanitize on save, `render()` on display). Never echo article HTML without it.
- List features are generic: `Searchable` model trait + `x-admin.filter-bar`; bulk actions via `BulkActionController::RESOURCES`; drag reorder via `ReorderController::RESOURCES` + `x-admin.table :sort-url`; inline toggles via `x-admin.status-toggle` with controllers returning `toggleResponse()`.
- Permissions: an active `admin` passes every check via `Gate::before`. Other staff (e.g. `manager`) can view, create and edit content through `app/Policies` (`StaffContentPolicy`) but cannot delete it. Settings, SEO and theme sit behind the `manage-settings` gate, and bulk delete behind `delete-content`. New destroy actions must call `Gate::authorize('delete', $model)`, and views should wrap their delete forms in `@can`.
- Activity log: add the `LogsActivity` trait to new admin-managed models. `Setting::set()` and auth events log themselves. `ActivityLog::$enabled = false` turns recording off, as the seeder does.
- Public article queries must use `Article::published()` (respects scheduled `published_at`). The app timezone is Asia/Riyadh (hardcoded in `config/app.php`; stored timestamps are Riyadh wall time).

### Maintenance routes
`Admin\SystemController` (`/admin/system`, `admin:admin` only, POST + CSRF) runs a fixed allow-list of artisan commands (`SystemController::COMMANDS`: migrate, optimize:clear, config/route/view cache, storage:link) for shared hosting without shell access. Never accept arbitrary command names; add new commands to the allow-list instead. The old public `/migrate` and `/artisan/{command}` routes were removed on purpose.

## Deployment

Hosting is Namecheap shared hosting (cPanel), not Laravel Cloud. `.github/workflows/deploy.yml` runs on every push to `main`. It builds assets in CI, rsyncs over SSH (port 21098, excluding `.env`, `storage/app/public`, and the SQLite DB), then runs `migrate --force`, `optimize:clear`, and `config`/`route`/`view:cache` on the server. **Pushing to `main` deploys to production.** `deploy-ftp.yml` is a manual FTP fallback. Details are in `DEPLOYMENT_NAMECHEAP.md` and `PRODUCTION_DEPLOYMENT_GUIDE.md` (both in Arabic).

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.3. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
