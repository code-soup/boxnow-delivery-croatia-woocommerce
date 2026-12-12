# Contributing to BoxNow Delivery for WooCommerce

Thank you for helping improve this plugin. This document covers local quality checks before opening a pull request.

## Requirements

- PHP 8.1+
- [Composer](https://getcomposer.org/)
- Node.js 22+ and npm (for front-end assets and JavaScript tests)

## PHP

Install dependencies:

```bash
composer install
```

| Command | Purpose |
| --- | --- |
| `composer lint` | PHP syntax lint (parallel-lint) |
| `composer test` | PHPUnit unit tests (Brain Monkey + stubs) |
| `composer test:coverage` | PHPUnit with PCOV coverage on `includes/` |
| `composer phpstan` | Static analysis at **level 5** (`phpstan.neon`) |
| `composer cs-check` | PHP CS Fixer dry-run (`.php-cs-fixer.dist.php`) |
| `composer cs-fix` | Apply PHP CS Fixer changes |
| `composer lint:phpcs` | WordPress Coding Standards (PHPCS) |

PHPUnit bootstrap lives in `tests/bootstrap.php`. Admin PHP templates under `includes/admin/views/` are excluded from coverage as presentation-only code.

### PHPStan

Analysis uses WordPress and WooCommerce stubs plus a small `plugin()` stub. One ignore is configured for `wp-admin/includes/file.php`, which exists only inside a full WordPress install; runtime code guards with `file_exists()` before `require_once`.

## JavaScript

```bash
npm ci
npm run build
```

| Command | Purpose |
| --- | --- |
| `npm run lint:scripts` | ESLint for `src/scripts` and `src/config` |
| `npm run test:js` | Vitest unit tests (`tests/js/`) |
| `npm run test:js:coverage` | Vitest with V8 coverage for `src/scripts` |

## Pull requests

Target the **`develop`** branch. CI runs PHPUnit, coverage, PHPStan, PHP CS Fixer, ESLint, and Vitest on each pull request.