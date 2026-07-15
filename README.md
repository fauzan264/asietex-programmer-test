# Laravel + Filament CRUD Application - IT Programmer Technical Test

This application was built for the **IT Programmer technical test**. The project uses **Laravel 11**, **Filament Admin Panel**, **MySQL**, and **UUID primary keys** to provide an admin web application with authentication, product master data, transactions, transaction items, relational database structure, and CRUD functionality.

## 1. Project Overview

The application includes:

- Admin login using Filament.
- Admin dashboard with data summaries.
- Master product CRUD.
- Transaction CRUD with multiple products per transaction.
- Relationship between transactions, transaction items, and products.
- UUID primary keys for all main tables.
- Automatic transaction item price calculation.
- Automatic subtotal, discount, and grand total calculation.
- Automatic stock reduction and stock restoration.
- Seeder for the admin account and sample product data.

The application can be accessed at:

```text
http://127.0.0.1:8000/admin
```

## 2. System Requirements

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
- UUID primary keys
- Eloquent ORM
- Blade / Livewire from Filament

## 4. ERD

```mermaid
erDiagram
    users {
        uuid id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    products {
        uuid id PK
        string code UK
        string name
        string unit
        decimal price
        int stock
        text description
        timestamp created_at
        timestamp updated_at
    }

    transactions {
        uuid id PK
        string transaction_number UK
        date transaction_date
        string customer_name
        decimal subtotal
        decimal discount
        decimal grand_total
        text notes
        timestamp created_at
        timestamp updated_at
    }

    transaction_items {
        uuid id PK
        uuid transaction_id FK
        uuid product_id FK
        int quantity
        decimal unit_price
        decimal total_price
        timestamp created_at
        timestamp updated_at
    }

    transactions ||--o{ transaction_items : has_many
    products ||--o{ transaction_items : used_in
```

## 5. Feature Structure

### 5.1 Login

The login feature uses Filament's built-in authentication.

Demo account:

```text
Email    : admin@example.com
Password : password
```

### 5.2 Dashboard

The dashboard is available at `/admin` after login.

The dashboard displays:

- Total products.
- Total transactions.
- Total revenue.

Related file:

```text
app/Filament/Widgets/StatsOverview.php
```

### 5.3 Master Products

Menu:

```text
Master Data > Products
```

Product fields:

- Product code
- Product name
- Unit
- Price
- Stock
- Description

Implemented logic:

- Create product data.
- View product details.
- Update product data.
- Delete product data.
- Validate unique product code.
- Prevent product deletion if it is already used in transaction items.

Related files:

```text
app/Filament/Resources/ProductResource.php
app/Models/Product.php
```

### 5.4 Transactions

Menu:

```text
Transactions > Transactions
```

Transaction header fields:

- Transaction number
- Transaction date
- Customer name
- Discount
- Notes

Transaction item fields:

- Product
- Quantity

Calculated fields:

- Unit price
- Total price
- Subtotal
- Grand total

Implemented logic:

- Create transaction with one or more products.
- View transaction details.
- Update transaction.
- Delete transaction.
- Transaction items must select products from master data.
- Unit price is automatically taken from the selected product.
- Item total is automatically calculated from product price multiplied by quantity.
- Transaction subtotal is calculated from all transaction items.
- Grand total is calculated from subtotal minus discount.
- Product stock is automatically reduced when a transaction is created.
- Old stock is restored when a transaction is updated, then recalculated based on the new transaction items.
- Product stock is restored when a transaction is deleted.
- Transaction is rejected if product stock is insufficient.

Related files:

```text
app/Filament/Resources/TransactionResource.php
app/Filament/Resources/TransactionResource/Pages/CreateTransaction.php
app/Filament/Resources/TransactionResource/Pages/EditTransaction.php
app/Models/Transaction.php
app/Models/TransactionItem.php
```

## 6. Database Structure

### 6.1 `users` Table

Used for admin login.

Main columns:

- `id` UUID primary key
- `name`
- `email`
- `email_verified_at`
- `password`
- `remember_token`
- `created_at`
- `updated_at`

Migration:

```text
database/migrations/0001_01_01_000000_create_users_table.php
```

### 6.2 `products` Table

Used for master product data.

Main columns:

- `id` UUID primary key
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
database/migrations/2026_07_14_000001_create_products_table.php
```

### 6.3 `transactions` Table

Used for transaction header data.

Main columns:

- `id` UUID primary key
- `transaction_number`
- `transaction_date`
- `customer_name`
- `subtotal`
- `discount`
- `grand_total`
- `notes`
- `created_at`
- `updated_at`

Migration:

```text
database/migrations/2026_07_14_000002_create_transactions_table.php
```

### 6.4 `transaction_items` Table

Used for transaction detail data.

Main columns:

- `id` UUID primary key
- `transaction_id` UUID foreign key
- `product_id` UUID foreign key
- `quantity`
- `unit_price`
- `total_price`
- `created_at`
- `updated_at`

Relationships:

```text
transaction_items.transaction_id -> transactions.id
transaction_items.product_id -> products.id
```

Migration:

```text
database/migrations/2026_07_14_000003_create_transaction_items_table.php
```

## 7. Installation Guide

### 7.1 Go to Project Directory

```bash
cd /Users/fauzan264/projects/test/asietex-programmer-test
```

### 7.2 Install PHP Dependencies

```bash
composer install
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

## 8. MySQL Configuration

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

## 10. Important Commands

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

## 11. Important Files

```text
composer.json
routes/web.php
app/Models/Concerns/HasUuid.php
app/Models/User.php
app/Models/Product.php
app/Models/Transaction.php
app/Models/TransactionItem.php
app/Providers/Filament/AdminPanelProvider.php
app/Filament/Resources/ProductResource.php
app/Filament/Resources/TransactionResource.php
app/Filament/Resources/TransactionResource/Pages/CreateTransaction.php
app/Filament/Resources/TransactionResource/Pages/EditTransaction.php
app/Filament/Widgets/StatsOverview.php
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/2026_07_14_000001_create_products_table.php
database/migrations/2026_07_14_000002_create_transactions_table.php
database/migrations/2026_07_14_000003_create_transaction_items_table.php
database/seeders/DatabaseSeeder.php
```

## 12. Current Project Status

Current application status:

```text
Ready to run
```

Validation commands:

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan route:list --except-vendor
```
