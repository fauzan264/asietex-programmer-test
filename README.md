# Laravel + Filament CRUD Application - IT Programmer Technical Test

This application was built for the **IT Programmer technical test**. The project uses **Laravel 11** and **Filament Admin Panel** to provide a web-based application with authentication, master data, transaction data, relational database structure, and CRUD functionality.

## 1. Project Overview

This project is not an empty boilerplate. The main application logic has already been implemented, including:

- Admin login using Filament.
- Admin dashboard with data summaries.
- Master item CRUD.
- Sales transaction CRUD.
- Relationship between sales transactions and master items.
- Automatic transaction price calculation.
- Automatic stock reduction and stock restoration.
- Seeder for the admin account and sample item data.

The application can be accessed at:

```text
http://127.0.0.1:8000/admin
```

## 2. System Requirements

Make sure your system has the following installed:

- PHP `>= 8.2`
- Composer
- MySQL
- Terminal / Command Prompt

This project is locked to PHP `8.2.28` compatibility through Composer configuration:

```json
"platform": {
    "php": "8.2.28"
}
```

## 3. Tech Stack

- Laravel 11
- Filament 3
- PHP 8.2
- MySQL as the default database
- Eloquent ORM
- Blade / Livewire from Filament

## 4. Feature Structure

### 4.1 Login

The login feature uses Filament's built-in authentication.

Demo account:

```text
Email    : admin@example.com
Password : password
```

### 4.2 Dashboard

The dashboard is available at `/admin` after login.

The dashboard displays:

- Total master items.
- Total sales transactions.
- Total sales amount.

Related file:

```text
app/Filament/Widgets/StatsOverview.php
```

### 4.3 Master Item Data

Menu:

```text
Master Data > Barang
```

Item fields:

- Item code
- Item name
- Unit
- Price
- Stock
- Description

Implemented logic:

- Create item data.
- View item details.
- Update item data.
- Delete item data.
- Validate unique item code.
- Prevent item deletion if it is already used in a transaction.

Related files:

```text
app/Filament/Resources/ItemResource.php
app/Models/Item.php
```

### 4.4 Sales Transactions

Menu:

```text
Transaksi > Penjualan
```

Transaction fields:

- Invoice number
- Transaction date
- Customer name
- Item
- Quantity
- Notes

Implemented logic:

- Create sales transaction.
- View transaction details.
- Update transaction.
- Delete transaction.
- Transaction must select an item from master data.
- Unit price is automatically taken from the selected master item.
- Total amount is automatically calculated from item price multiplied by quantity.
- Item stock is automatically reduced when a transaction is created.
- Old stock is restored when a transaction is updated, then recalculated based on the new transaction data.
- Item stock is restored when a transaction is deleted.
- Transaction is rejected if item stock is insufficient.

Related files:

```text
app/Filament/Resources/SaleResource.php
app/Filament/Resources/SaleResource/Pages/CreateSale.php
app/Filament/Resources/SaleResource/Pages/EditSale.php
app/Models/Sale.php
```

## 5. Database Structure

### 5.1 `users` Table

Used for admin login.

Default Laravel migration:

```text
database/migrations/0001_01_01_000000_create_users_table.php
```

### 5.2 `items` Table

Used for master item data.

Main columns:

- `id`
- `code`
- `name`
- `unit`
- `price`
- `stock`
- `description`
- `created_at`
- `updated_at`

Migration:

```text
database/migrations/2026_07_14_000001_create_items_table.php
```

### 5.3 `sales` Table

Used for sales transaction data.

Main columns:

- `id`
- `invoice_number`
- `sale_date`
- `customer_name`
- `item_id`
- `quantity`
- `unit_price`
- `total_amount`
- `notes`
- `created_at`
- `updated_at`

Relationship:

```text
sales.item_id -> items.id
```

Migration:

```text
database/migrations/2026_07_14_000002_create_sales_table.php
```

## 6. Project Creation Flow from Scratch

This section explains the development flow from a fresh Laravel project to a Laravel + Filament CRUD application.

### 6.1 Create Laravel Project

```bash
composer create-project laravel/laravel asietex-programmer-test
cd asietex-programmer-test
```

### 6.2 Lock PHP Version for Compatibility

Because the environment uses PHP 8.2, the dependency platform is locked to PHP 8.2.28.

```bash
composer config platform.php 8.2.28
```

This project uses Laravel 11:

```bash
composer require laravel/framework:^11.0 -W
```

### 6.3 Install Filament

```bash
composer require filament/filament:^3.3 -W
php artisan filament:install --panels
```

This command creates the Filament admin panel provider at:

```text
app/Providers/Filament/AdminPanelProvider.php
```

### 6.4 Create Master Item Model and Migration

```bash
php artisan make:model Item -m
```

The `items` migration is used to store master item data.

Relationship in the `Item` model:

```php
public function sales(): HasMany
{
    return $this->hasMany(Sale::class);
}
```

### 6.5 Create Sales Transaction Model and Migration

```bash
php artisan make:model Sale -m
```

The `sales` migration is created with a foreign key to the `items` table.

Relationship in the `Sale` model:

```php
public function item(): BelongsTo
{
    return $this->belongsTo(Item::class);
}
```

### 6.6 Create Filament Resource for Master Items

```bash
php artisan make:filament-resource Item --generate --view
```

The generated resource was then customized to include:

- Item input form.
- Item list table.
- Unique code validation.
- View, edit, and delete actions.
- Validation to prevent deleting items that are already used in transactions.

Main file:

```text
app/Filament/Resources/ItemResource.php
```

### 6.7 Create Filament Resource for Sales Transactions

```bash
php artisan make:filament-resource Sale --generate --view
```

The generated resource was then customized to include:

- Sales transaction form.
- Item select field from master data.
- Sales transaction list table.
- Automatic price calculation.
- Stock reduction and restoration logic.

Main files:

```text
app/Filament/Resources/SaleResource.php
app/Filament/Resources/SaleResource/Pages/CreateSale.php
app/Filament/Resources/SaleResource/Pages/EditSale.php
```

### 6.8 Create Dashboard Widget

A dashboard widget was created to display application statistics.

File:

```text
app/Filament/Widgets/StatsOverview.php
```

The widget is registered in the panel provider:

```text
app/Providers/Filament/AdminPanelProvider.php
```

### 6.9 Create Seeder

The seeder is used to create the admin account and sample item data.

File:

```text
database/seeders/DatabaseSeeder.php
```

Admin account:

```text
Email    : admin@example.com
Password : password
```

### 6.10 Redirect Root URL to Admin Panel

The root route `/` is redirected to `/admin`.

File:

```text
routes/web.php
```

Route content:

```php
Route::redirect('/', '/admin');
```

## 7. Installation Guide for Existing Project

Follow these steps to run this project locally.

### 7.1 Go to Project Directory

```bash
cd /Users/fauzan264/projects/test/asietex-programmer-test
```

### 7.2 Install PHP Dependencies

```bash
composer install
```

If dependencies need to be resolved again:

```bash
composer update -W
```

### 7.3 Create Environment File

If the `.env` file does not exist:

```bash
cp .env.example .env
```

### 7.4 Generate Application Key

```bash
php artisan key:generate
```

## 8. Database Configuration

This project uses **MySQL as the default database**.

### 8.1 MySQL Configuration

Update `.env` like this:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

Create the MySQL database first:

```sql
CREATE DATABASE laravel;
```

Or using terminal:

```bash
mysql -u root -e "CREATE DATABASE laravel;"
```

After updating `.env`, clear Laravel configuration cache:

```bash
php artisan config:clear
php artisan cache:clear
```

Then run migration and seeder:

```bash
php artisan migrate:fresh --seed
```

Important note:

```text
Make sure the MySQL database exists before running migrations.
If the database is empty, run php artisan migrate:fresh --seed to create all tables and seed demo data.
```

## 9. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000/admin
```

Login using:

```text
Email    : admin@example.com
Password : password
```

## 10. How to Use the Application

### 10.1 Admin Login

1. Open `/admin`.
2. Enter the demo email and password.
3. After login, the user will be redirected to the Filament dashboard.

### 10.2 Manage Master Items

1. Open menu `Master Data > Barang`.
2. Click `New barang` or the create button.
3. Fill in the item data.
4. Save the data.
5. The item will appear in the item table.

### 10.3 Create Sales Transaction

1. Open menu `Transaksi > Penjualan`.
2. Click the create transaction button.
3. Fill in invoice number, date, customer, item, and quantity.
4. Save the transaction.
5. The system automatically takes the price from the selected item.
6. The system automatically calculates the total amount.
7. The system automatically reduces the item stock.

### 10.4 Update Sales Transaction

When a transaction is updated:

1. Stock from the old transaction is restored first.
2. The system checks stock availability based on the new transaction data.
3. If stock is sufficient, the transaction is saved.
4. Item stock is reduced based on the new transaction quantity.

### 10.5 Delete Sales Transaction

When a transaction is deleted:

1. The system restores the item stock.
2. The transaction record is deleted.

## 11. Important Commands

### Run application

```bash
php artisan serve
```

### Reset database and seed again

```bash
php artisan migrate:fresh --seed
```

### Run tests

```bash
php artisan test
```

### View application routes

```bash
php artisan route:list --except-vendor
```

### Format PHP code

```bash
./vendor/bin/pint
```

### Clear Laravel cache

```bash
php artisan optimize:clear
```

## 12. Important Files

```text
composer.json
routes/web.php
app/Models/User.php
app/Models/Item.php
app/Models/Sale.php
app/Providers/Filament/AdminPanelProvider.php
app/Filament/Resources/ItemResource.php
app/Filament/Resources/SaleResource.php
app/Filament/Resources/SaleResource/Pages/CreateSale.php
app/Filament/Resources/SaleResource/Pages/EditSale.php
app/Filament/Widgets/StatsOverview.php
database/migrations/2026_07_14_000001_create_items_table.php
database/migrations/2026_07_14_000002_create_sales_table.php
database/seeders/DatabaseSeeder.php
```

## 13. Current Project Status

Current application status:

```text
Ready to run
```

Validation commands that have been executed:

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan route:list --except-vendor
```

Result:

- Migration completed successfully.
- Seeder completed successfully.
- Tests passed successfully.
- Filament admin routes registered successfully.

## 14. Additional Notes

Possible future improvements:

- Filter sales transactions by date.
- Auto-generate invoice numbers.
- Export sales reports to Excel or PDF.
- Admin roles and permissions.
- Item image upload.
- Sales chart on the dashboard.
