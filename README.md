# 🥐 GH Delights — Laravel Shop System

A full-featured artisan pastry shop e-commerce system built with Laravel 11.

---

## 📋 Feature Coverage

| Module | Features |
|--------|----------|
| **MP1 – Products** | CRUD with DataTable, soft delete & restore, single photo, multiple photos (gallery), Excel import |
| **MP2 – Users** | Registration with photo upload, profile update with photo, DataTable listing, status toggle (active/inactive), role management |
| **MP3 – Auth** | Email verification on registration, only verified users can login, admin routes protected by middleware |
| **MP4 – Reviews** | Customers who bought & received can post/edit reviews, admin datatable with delete |
| **MP5 – Validation** | FormRequest validation for products/services, registration validation |
| **MP6 – Filters** | Search by name/brand/description (Scout), filter by price range, category, brand, type |
| **MP7 – Charts** | Yearly sales bar chart, date-range bar chart with datepicker, pie chart (% sales per product) |
| **MP8 – Search** | LIKE query search, Model search (Scout + TNTSearch), result pagination |
| **Transactions** | Order placement email, admin status update with email + PDF receipt attachment |

---

## 🛠️ Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js (for Vite assets, optional)

---

## 🚀 Installation (Windows + XAMPP)

### Step 1 — Enable PHP extensions in XAMPP
Open `C:\xampp\php\php.ini` and uncomment these lines (remove the `;`):
```
extension=gd
extension=zip
extension=pdo_mysql
extension=fileinfo
extension=mbstring
extension=openssl
```
Then **restart XAMPP Apache**.

### Step 2 — Install dependencies
```cmd
cd C:\xampp\htdocs\gh-delights
composer install --ignore-platform-req=ext-gd
```

### Step 3 — Environment setup (Windows — use `copy`, not `cp`)
```cmd
copy .env.example .env
php artisan key:generate
```

### Step 4 — Configure `.env`
Open `.env` and set your database:
```
DB_DATABASE=gh_delights
DB_USERNAME=root
DB_PASSWORD=
```
For mail during development, set `MAIL_MAILER=log` (emails go to `storage/logs/laravel.log`).

### Step 5 — Create the database
Open **phpMyAdmin** → create a new database named `gh_delights`.

### Step 6 — Run migrations & seed
```cmd
php artisan migrate --seed
```

### Step 7 — Storage symlink
```cmd
php artisan storage:link
```

### Step 8 — Build search index
```cmd
php artisan scout:import "App\Models\Product"
```

### Step 9 — Serve
```cmd
php artisan serve
```
Then open **http://localhost:8000**

> **XAMPP alternative:** Place the folder in `C:\xampp\htdocs\gh-delights` and visit `http://localhost/gh-delights/public`

---

## 🔑 Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@ghdelights.com | password |
| Customer | mia@example.com | password |
| Customer | carlo@example.com | password |

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Product, User, Order, Review, Chart, Dashboard
│   │   ├── Auth/           # Register, Login
│   │   └── Customer/       # Home, Cart, Order, Review, Profile
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/
│       ├── ProductRequest.php
│       └── UserRequest.php
├── Imports/
│   └── ProductsImport.php  # Excel import
├── Mail/
│   ├── OrderPlaced.php
│   └── OrderStatusUpdated.php  # with PDF attachment
└── Models/
    ├── User, Category, Product, ProductPhoto
    ├── Order, OrderItem, Review

database/
├── migrations/             # All table migrations
└── seeders/
    └── DatabaseSeeder.php  # Complete seed data

resources/views/
├── layouts/
│   ├── app.blade.php       # Public layout (GH Delights design)
│   └── admin.blade.php     # Admin panel layout
├── home/                   # Homepage with hero, products, filters
├── admin/                  # All admin views
├── auth/                   # Login, register, verify-email
├── customer/               # Cart, checkout, orders, profile
├── emails/                 # Order confirmation, status update
└── pdf/
    └── receipt.blade.php   # PDF receipt for email attachment
```

---

## 🏗️ Database Design (2NF+)

```
users           – id, name, email, password, photo, phone, address, role, status
categories      – id, name, slug, description, type
products        – id, name, slug, description, price, stock, brand, type,
                   primary_photo, category_id, is_featured, status
product_photos  – id, product_id, path, order
orders          – id, order_number, user_id, subtotal, tax, total,
                   shipping_*, payment_method, payment_status, status
order_items     – id, order_id, product_id, quantity, unit_price, subtotal
reviews         – id, user_id, product_id, order_id, rating, title, body, status
```

---

## 📦 Key Packages

| Package | Purpose |
|---------|---------|
| `yajra/laravel-datatables-oracle` | Server-side DataTables |
| `maatwebsite/excel` | Excel import (MP1) |
| `barryvdh/laravel-dompdf` | PDF receipt generation |
| `laravel/scout` + `teamtnt/tntsearch` | Full-text search (MP8) |
| `intervention/image` | Image processing |

---

## 🎨 UI Design

The frontend faithfully replicates the **GH Delights** design from the provided HTML:
- Playfair Display + Lato fonts
- Warm cream/pink/brown palette
- Glassmorphism navbar
- Animated hero section
- Scrolling product strip
- Reveal animations on scroll
- Responsive grid layouts

---

## 📄 Excel Import Format

| Column | Required | Example |
|--------|----------|---------|
| name | ✅ | Butter Croissant |
| description | ❌ | Flaky golden pastry |
| price | ✅ | 65 |
| stock | ❌ | 50 |
| brand | ❌ | GH Classic |
| type | ❌ | product / service |
| category | ✅ | Pastries |
"# GH-delightsFinal" 
"# GH-delightsFinal" 
"# gh-delights" 
"# gh-delights" 
