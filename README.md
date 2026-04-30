# 🏭 WarehouseOS — Inventory Management System

A full-featured warehouse inventory management system built with **Laravel 11**, featuring real-time stock tracking, purchase orders, supplier management, alerts, and rich reporting.

---

## ✅ Requirements

- **PHP 8.2+** (with extensions: pdo_sqlite or pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json)
- **Composer** (https://getcomposer.org)
- **Node.js** is NOT required (uses CDN assets)
- **SQLite** (built into PHP — zero setup!) or MySQL 8+

---

## 🚀 Quick Setup (5 Minutes)

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup (SQLite — easiest!)
The default config uses SQLite. Just run:
```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

> **Using MySQL instead?** Edit `.env`:
> ```
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=warehouse_ims
> DB_USERNAME=root
> DB_PASSWORD=your_password
> ```
> Then create the database: `CREATE DATABASE warehouse_ims;`

### 4. Run the Server
```bash
php artisan serve
```
Open: **http://localhost:8000**

---

## 🔐 Demo Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@warehouse.com | password |
| **Manager** | manager@warehouse.com | password |
| **Staff** | staff@warehouse.com | password |

---

## 📋 Features

### Dashboard
- Live KPI stats (products, stock value, alerts, orders)
- Stock movement chart (last 30 days)
- Category distribution doughnut chart
- Recent alerts panel
- Top active products

### Products
- Full CRUD with SKU, barcode, location
- Stock level indicators (out/low/normal/overstock)
- Per-product transaction history
- Category filtering + search

### Categories
- Inline create/edit modals
- Color coding
- Product count tracking

### Stock Movements
- Types: In, Out, Adjustment, Damage, Return, Transfer
- Full audit trail with before/after quantities
- Quick stock adjustment modal
- Date range filtering

### Purchase Orders
- Full PO lifecycle: Draft → Pending → Approved → Ordered → Partial → Received
- Line-item receive workflow (partial receipts supported)
- Auto stock update on receipt
- Supplier linkage

### Suppliers
- Full supplier profiles
- Order history
- Credit limits and payment terms

### Alerts
- Auto-generated on low stock, out of stock, overstock
- Severity levels: Critical / Warning / Info
- Bulk resolve

### Reports
- **Valuation**: Full inventory value at cost and retail
- **Movement**: Filterable transaction history with summaries
- **Suppliers**: Spend analytics per supplier

### Users & Roles (Admin only)
- Roles: Admin, Manager, Staff
- Granular permissions
- User management UI

---

## 🗂 Project Structure

```
warehouse-ims/
├── app/
│   ├── Http/Controllers/    # All controllers
│   ├── Models/              # Eloquent models
│   ├── Providers/           # Service providers
│   └── Services/            # AlertService
├── config/                  # Laravel config files
├── database/
│   ├── migrations/          # All DB migrations
│   └── seeders/             # Demo data seeder
├── resources/views/         # Blade templates
│   ├── auth/                # Login page
│   ├── layouts/             # App shell
│   ├── dashboard/
│   ├── products/
│   ├── categories/
│   ├── stock/
│   ├── suppliers/
│   ├── orders/
│   ├── reports/
│   ├── alerts/
│   └── users/
├── routes/web.php           # All routes
└── public/                  # Web root
```

---

## 🛠 Troubleshooting

**Permission errors:**
```bash
chmod -R 775 storage bootstrap/cache
```

**Class not found:**
```bash
composer dump-autoload
```

**Reset demo data:**
```bash
php artisan migrate:fresh --seed
```

**Clear caches:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```
