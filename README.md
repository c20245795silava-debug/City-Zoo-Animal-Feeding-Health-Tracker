# City Zoo Animal Feeding & Health Tracker

A Laravel and Inertia application for maintaining zoo animal records and recording feedings and health observations.

## Architecture and database design

The zoo domain is normalized into five tables: `enclosures`, `zookeepers`, `animals`, `feed_types`, and `feeding_logs`. See [the design notes](docs/architecture-and-database-design.md) for the raw-table analysis, functional dependencies, relationships, and business rules.

Animal and feeding-log create/update requests have dedicated Form Request validation classes. `ZooService` sanitizes and normalizes their data, enforces daily species feed limits, applies the Poor-condition veterinary flag, and performs writes in database transactions. Controllers provide paginated/eager-loaded index data, creation dependencies, and delegate writes to the service.

## Local setup

1. Install PHP/Composer and Node.js dependencies with `composer install` and `npm install`.
2. Copy `.env.example` to `.env` if needed and generate a local key with `php artisan key:generate`.
3. Configure the database in `.env`. For SQLite, create `database/database.sqlite` if it does not exist.
4. Run `php artisan migrate --seed`.
5. Start the Laravel and Vite development servers with `composer run dev`.

## Validation

```text
php artisan test --compact
npm run format:check
npx eslint .
npm run build:ssr
```
