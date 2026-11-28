# BoxNow delivery (Croatia) — Cloud Agents

## Pull requests

GitHub **default branch stays `master`**. For feature/fix work on this plugin, branch from and open PRs into **`develop`**.

Team-wide bases (FZWL multisite environment):

| Repository | PR base |
|------------|---------|
| **boxnow-delivery-croatia-woocommerce** (this repo) | **`develop`** |
| **fzwl** | `dev` |
| **crollective** | `dev` |

Target **`master`** only when the task is explicit (release, hotfix). Full playbook: user store `workflows/fzwl-team-pr-bases.md`.

## Dependencies and assets

Run from **this repo root** when `vendor/` or `dist/` is missing, after pulling, or when `composer.json` / `package.json` changed:

- **`composer install`**
- **`npm ci && npm run build`** (or `npm install && npm run build`)

Same applies to **fzwl** and **crollective** when you touch those trees.

## Model selection

Before any `Task` subagent: ask which model to use (Composer 2.5 recommended; not fast). If no answer within 30 seconds, use **`composer-2.5`**.