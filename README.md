# Laravel Projects

This repository contains a Laravel project hub and POS assessment projects.

## Access

http://213.35.112.235:8082/

## Final Project POS

Open **Final Project - Complete Point-of-Sale System** from the project hub. The POS has its own `final_project` database connection and migration set, keeping its products, customers, staff, and sales separate from the formative assessments.

The setup script creates and seeds the `final_project` SQLite database. To set it up separately, run:

```powershell
New-Item -ItemType File -Path database\final_project.sqlite -Force
php artisan migrate --database=final_project --path=database/migrations/final_project
php artisan db:seed --database=final_project --class="Database\Seeders\FinalProjectSeeder"
php artisan storage:link
```

Visit `/final-project/register` to create the first staff account, then sign in to manage products, customers, staff, and sales. With the default SQLite setup, enable PHP's `pdo_sqlite`, `fileinfo`, and `gd` extensions for database access, image validation, and image preparation.