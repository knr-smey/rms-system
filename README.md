# RMS System

Laravel 12 + Filament 5 starter project with Product CRUD and role/permission setup.

## Requirements

- PHP 8.2+
- Composer 2+
- Node.js 20+
- npm 10+
- PostgreSQL (or update .env for your database)

## Quick Start (After Clone)

1. Clone and enter project

```bash
git clone <your-repo-url>
cd rms-system
```

2. Install dependencies

```bash
composer install
npm install
```

3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database in .env

Set these values to match your local DB:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=rms_system
DB_USERNAME=postgres
DB_PASSWORD=secret
```

5. Run migration and seed

```bash
php artisan migrate
php artisan db:seed
```

6. Build frontend assets

```bash
npm run build
```

7. Run application

```bash
php artisan serve
```

Open:

- App: http://127.0.0.1:8000
- Filament Admin: http://127.0.0.1:8000/admin

## Default Accounts

- Super Admin
	- Email: superadmin@gmail.com
	- Password: password
	- Role: super_admin

- Admin
	- Email: admin@example.com
	- Password: password
	- Role: admin

- Staff
	- Email: test@example.com
	- Password: password
	- Role: staff

## Seeder Notes

- Roles and permissions are created in database/seeders/RolePermissionSeeder.php.
- Super admin user is created in database/seeders/UserSeeder.php.
- Main seeder entrypoint is database/seeders/DatabaseSeeder.php.

## Environment Overrides

You can override seeded credentials in .env:

```env
SUPER_ADMIN_EMAIL=superadmin@gmail.com
SUPER_ADMIN_NAME=Super Admin
SUPER_ADMIN_PASSWORD=password

ADMIN_EMAIL=admin@example.com
ADMIN_NAME=System Admin
ADMIN_PASSWORD=password
```

## Product CRUD

Product CRUD is available in Filament admin panel:

- List: /admin/products
- Create: /admin/products/create

## Troubleshooting

- If you see 403 on /admin, the logged in user likely has no role.
- Rerun seeders:

```bash
php artisan db:seed
```

- Then log out and log in again.
