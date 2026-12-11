# Contributing to Omnipoint AI

Thanks for your interest in improving Omnipoint AI.

## Setup

Requires PHP 7.4+, Composer, Node.js 22+, and pnpm 12+.

```bash
composer install
pnpm install
```

## Commands

| Command           | Purpose                         |
| ----------------- | ------------------------------- |
| `composer lint`   | PHP lint + PHPCS (quality gate) |
| `composer format` | Auto-fix with PHPCBF            |
| `composer pot`    | Regenerate the POT file         |
| `pnpm run format` | Format JS/CSS/JSON              |

## Code Style

- PHP 7.4+; target WordPress 7.0+. PSR-4: `Nilambar\OmnipointAi\` → `src/`.
- Tabs, LF endings, short array syntax; WordPress Coding Standards.
- Every PHP file needs `declare( strict_types=1 );` and an `ABSPATH` guard.
- Import classes via `use`; avoid fully-qualified names.
- Text domain `omnipoint-ai`; escape all output with `esc_html__()`, `esc_attr__()`, etc.

## Before Submitting

Run `composer lint` and `pnpm run format`, and fix all warnings. Regenerate the POT file with `composer pot` if you changed user-facing strings.

## Pull Requests

- Keep each PR focused on one change, branched off the default branch.
- Describe the problem, the approach, and how you tested it; link related issues.
- Add a screenshot or recording for UI changes.
- Avoid reformatting unrelated files.

## Reporting Issues

Open an issue at <https://github.com/ernilambar/omnipoint-ai/issues> with the plugin, WordPress, and PHP versions, reproduction steps, and relevant logs.

## License

By contributing, you agree that your contributions are licensed under the [GPLv2 or later](LICENSE).
