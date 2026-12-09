# Contributing to To-Let Mama

Thanks for your interest in improving To-Let Mama, the rental platform for bachelor students in Dhaka.

## Development setup

Follow [Getting started](README.md#getting-started). A single `docker compose up --build` starts the frontend, the API and MySQL.

## Workflow

1. Open or pick an issue.
2. Create a branch from `main`:
   - `feat/<short-name>` for features
   - `fix/issue-<number>-<short-name>` for bug fixes
   - `docs/<short-name>` for documentation
3. Commit using [Conventional Commits](https://www.conventionalcommits.org/): `feat:`, `fix:`, `docs:`, `refactor:`, `style:`, `test:`.
4. Open a pull request and fill in the template.

> [!WARNING]
> Every pull request must pass CI (lint, build and tests). When deployment is enabled, every merge into `main` **deploys to production** automatically, so make sure migrations are safe to run with `--force`.

## Code style

| Part | Tool | Command |
| --- | --- | --- |
| Frontend (React) | Oxlint | `npm run lint` |
| Backend (PHP) | Laravel Pint | `docker compose exec backend ./vendor/bin/pint` |
| Backend tests | PHPUnit | `docker compose exec backend php artisan test` |

## Ground rules

- Keep the **student-only rule** intact: student accounts must use a university email (see `AuthController::isEduEmail`).
- Put every authorization check **on the server**; the frontend only hides buttons.
- New tables need a migration with foreign keys and the right `onDelete` behaviour.
- When you change the schema, API or a user flow, update the matching document in [`docs/`](docs/README.md).
