# Tache Todo

Single-user Laravel todo app styled from the provided mockups. The project runs in Docker with Laravel Sail and uses PostgreSQL for the application database.

## Stack

- Laravel 13
- Blade + Alpine.js
- Laravel Sail
- PostgreSQL
- Vite for asset building

## Run Locally

From `/Users/anakha/Documents/OtherProjects/Codex/tache-todo`:

```sh
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
```

Open [http://localhost](http://localhost).

If you want to rebuild frontend assets after editing CSS or Blade views:

```sh
./vendor/bin/sail npm run build
```

For live frontend development:

```sh
./vendor/bin/sail npm run dev
```

## Useful Commands

```sh
./vendor/bin/sail artisan test
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail down
```

## Features

- Dashboard with total, done, remaining, and high-priority counts
- Search by title or notes
- Filters for all, active, done, and high-priority tasks
- Inline quick-add plus a full create-task page
- Edit side panel and delete confirmation modal
- Seed data matching the sample content from the mockups
