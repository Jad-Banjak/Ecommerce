# Digital Hub — E-Commerce Platform

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-Educational-lightgrey)](#license)

A full-stack **PHP + MySQL** e-commerce application with a **customer storefront** and **admin dashboard**. Built with object-oriented PHP, jQuery, AJAX, and Bootstrap 5. Runs locally on **XAMPP** or **WAMP**.

**Author:** [Jad Banjak](https://github.com/Jad-Banjak) · [LinkedIn](https://www.linkedin.com/in/jadbanjak/)

---

## Table of contents

- [Overview](#overview)
- [Features](#features)
- [Tech stack](#tech-stack)
- [Project structure](#project-structure)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Demo accounts](#demo-accounts)
- [AJAX overview](#ajax-overview)
- [Screenshots](#screenshots)
- [Troubleshooting](#troubleshooting)
- [Security notes](#security-notes)
- [Future improvements](#future-improvements)
- [CV description](#cv-description)
- [License](#license)

---

## Overview

**Digital Hub** is an electronics-style online store. Customers browse products, manage a session cart, apply coupons, and place orders. Administrators manage catalog data, promotions, orders, and site content from a separate panel with dynamic (AJAX) operations.

| URL | Description |
|-----|-------------|
| `http://localhost/Ecommerce/` | Redirects to storefront |
| `http://localhost/Ecommerce/Client/` | Customer shop |
| `http://localhost/Ecommerce/Admin/` | Admin panel |

---

## Features

### Customer storefront

- Home page with categories, deals, bundles, and about section
- Shop with category / subcategory filters and stock filter
- Product details with image gallery
- Session-based cart (products and bundles) with live cart count (AJAX)
- User registration and login (bcrypt passwords)
- Checkout with billing address, coupons, and AJAX order placement
- Profile page with order history
- Lebanon-focused checkout defaults (country: Lebanon, city: Beirut)

### Admin panel

- Dashboard: orders, revenue, sales chart, recent orders, low-stock alerts
- CRUD: categories, subcategories, products (multi-image upload), deals, coupons, bundles
- Order management: details, status updates, shipping assignment (AJAX modals)
- Contact / about content and store-wide shipping fee setting
- Admin user management (role-based access)
- Secure login (bcrypt, PHP sessions, SweetAlert2 feedback)

> **Note:** Customers do **not** choose a shipping method (e.g. Motorcycle/Truck). A single flat shipping fee is applied from **Admin → Contacts → Shipping Price**. Shipping methods remain available in the admin panel for order management.

---

## Tech stack

| Layer | Technologies |
|-------|----------------|
| Backend | PHP 7.4+, OOP, PHP sessions |
| Database | MySQL / MariaDB (`mysqli`) |
| Frontend | HTML5, CSS3, JavaScript |
| Libraries | jQuery, AJAX (JSON), Bootstrap 5, Font Awesome, Bootstrap Icons |
| Admin UI | SB Admin, Chart.js, SweetAlert2, Simple DataTables |
| Server | Apache (XAMPP / WAMP) |

---

## Project structure

```text
Ecommerce/
├── index.php                    # Redirect → Client/
├── config/
│   ├── config.example.php       # DB template (commit this)
│   └── config.php               # Local credentials (gitignored)
├── database/
│   ├── database.sql             # Schema — import first
│   ├── schema.sql               # Same as database.sql
│   ├── seed.sql                 # Demo catalog + accounts
│   ├── install_admin.php        # One-time admin reset (localhost only)
│   ├── fix_admin_password.sql   # SQL: reset admin password
│   └── update_beirut.sql        # SQL: fix contact address text
├── docs/screenshots/            # Add README images here
├── Admin/                       # Back office
│   ├── actions/                 # Form & AJAX handlers
│   ├── assets/img/              # Uploaded images (gitignored)
│   ├── class/                   # DAL + domain classes
│   ├── common/                  # Layout partials
│   └── css/, js/
└── Client/                      # Storefront
    ├── actions/                 # Cart AJAX endpoints
    ├── class/                   # clientData (extends DAL)
    ├── common/                  # Layout + scripts
    └── css/, *.php
```

### Architecture

- **DAL** — `Admin/class/DAL.class.php` handles MySQL connections.
- **Entity classes** — `products`, `orders`, `users`, etc. extend DAL.
- **Pages + actions** — UI in `*.php`; mutations in `actions/` (JSON or redirect).
- **Client** reuses the DAL via `Client/class/client.class.php`.

---

## Requirements

- PHP **7.4+** with `mysqli` extension enabled
- MySQL **5.7+** or MariaDB **10.3+**
- Apache (XAMPP, WAMP, or similar)
- Web browser (Chrome, Firefox, Edge)

---

## Installation

### 1. Clone or download

```bash
git clone https://github.com/Jad-Banjak/Ecommerce.git
cd Ecommerce
```

Or extract the ZIP into your web root, e.g. `C:\xampp\htdocs\Ecommerce\`.

### 2. Start services

Open **XAMPP Control Panel** (or WAMP) and start **Apache** and **MySQL**.

### 3. Create the database

**phpMyAdmin (recommended)**

1. Open http://localhost/phpmyadmin  
2. **Import** → `database/database.sql` → **Go**  
3. **Import** → `database/seed.sql` → **Go** (demo data)

**Command line**

```bash
mysql -u root -p < database/database.sql
mysql -u root -p < database/seed.sql
```

### 4. Configure database connection

**Windows**

```cmd
copy config\config.example.php config\config.php
```

**Linux / macOS**

```bash
cp config/config.example.php config/config.php
```

Edit `config/config.php`:

```php
return [
    'servername' => '127.0.0.1',  // use 127.0.0.1 on Windows/XAMPP
    'username'   => 'root',
    'password'   => '',
    'dbname'     => 'Ecommerce',
    'port'       => 3306,
];
```

> Do **not** commit `config/config.php` — it is listed in `.gitignore`.

### 5. Uploads folder

Ensure this folder exists and is writable by Apache:

```text
Admin/assets/img/
```

The repository only tracks `.gitkeep`; uploaded product images are ignored by Git.

---

## Configuration

| File | Purpose |
|------|---------|
| `config/config.example.php` | Template committed to Git |
| `config/config.php` | Your local credentials (gitignored) |
| `config/db.config.php` | Legacy alternate path (also gitignored) |

If no config file exists, defaults match a standard XAMPP install: `127.0.0.1`, user `root`, empty password, database `Ecommerce`.

---

## Usage

1. Open the storefront: http://localhost/Ecommerce/Client/  
2. Register a customer account or use the demo customer (below).  
3. Browse products, add to cart, and checkout.  
4. Open the admin panel: http://localhost/Ecommerce/Admin/  
5. Log in as admin to manage products, orders, and content.

---

## Demo accounts

Available after importing `database/seed.sql`:

| Role | Login | Password |
|------|--------|----------|
| Admin | `admin` | `admin123` |
| Customer | `demo@customer.com` | `customer123` |

### Admin login issues?

If `admin` does not work (e.g. you only have custom users in the database):

1. Visit once: http://localhost/Ecommerce/database/install_admin.php  
2. Log in with `admin` / `admin123`  
3. **Delete** `database/install_admin.php` before deploying publicly  

Or run `database/fix_admin_password.sql` in phpMyAdmin.

### Demo coupon codes

| Code | Effect |
|------|--------|
| `WELCOME10` | 10% off entire cart |
| `AUDIO25` | 25% off SoundWave ANC Pro |
| `LAPTOP50` | $50 off AeroBook Pro 16 |
| `BUDS15` | 15% off SoundWave Buds 3 |

### Demo catalog includes

- 5 categories, 10 subcategories, 18 products  
- Active deals, bundles, and coupons  
- Sample orders for the demo customer  
- Contact info (Beirut, Lebanon)

Product images show **placeholders** until you upload files via **Admin → Products**.

---

## AJAX overview

AJAX improves UX with **no full page reload** on key actions. Endpoints return **JSON** where noted.

### Storefront

| Action | Endpoint |
|--------|----------|
| Add product to cart | `Client/actions/addtocart.php` |
| Add bundle to cart | `Client/actions/addbundletocart.php` |
| Place order | `Client/placeorder.php` (from `checkout.php`) |

### Admin

| Action | Endpoint |
|--------|----------|
| Load subcategories | `Admin/actions/get_subcategories.php` |
| CRUD operations | `Admin/actions/*.php` |
| Order details / items | `get_order_details.php`, `get_order_items.php`, … |
| Update order status | `update_order_status.php` |

Pattern: `e.preventDefault()` → `$.ajax({ dataType: 'json', ... })` → SweetAlert → reload or redirect.

---

## Screenshots

### Customer storefront

| Home | Shop |
|:---:|:---:|
| ![Storefront home](docs/screenshots/home.png) | ![Shop](docs/screenshots/shop.png) |

| Cart | Checkout |
|:---:|:---:|
| ![Cart](docs/screenshots/cart.png) | ![Checkout](docs/screenshots/checkout.png) |

| Login | Profile |
|:---:|:---:|
| ![Login](docs/screenshots/login.png) | ![Profile](docs/screenshots/myprofile.png) |

### Admin panel

| Dashboard | Categories |
|:---:|:---:|
| ![Admin dashboard](docs/screenshots/AdminDashboard.png) | ![Admin categories](docs/screenshots/AdminCategories.png) |

| Products | Deals |
|:---:|:---:|
| ![Admin products](docs/screenshots/AdminProduct.png) | ![Admin deals](docs/screenshots/AdminDeals.png) |

| Bundles | Orders |
|:---:|:---:|
| ![Admin bundles](docs/screenshots/AdminBundles.png) | ![Admin orders](docs/screenshots/AdminOrders.png) |

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Database connection error | Start MySQL in XAMPP; use `127.0.0.1` in `config/config.php`; import `database/database.sql` |
| Admin login fails | Run `database/install_admin.php` once or import `fix_admin_password.sql` |
| Checkout: “complete all fields” | Fill first name, last name, email, **address**, city, and ZIP (phone is optional) |
| Images not showing | Upload in Admin → Products; files go to `Admin/assets/img/` |
| Blank categories/products | Import `database/seed.sql` on a fresh database |
| Port 3306 in use | Change MySQL port in XAMPP or `config.php` |

---

## Security notes

- Never commit `config/config.php`, `.env`, or uploaded images.  
- Change all demo passwords before any public deployment.  
- Remove `database/install_admin.php` after creating the admin account.  
- This project uses educational-level security (mixed prepared/raw SQL). Not production-hardened without further work (see [Future improvements](#future-improvements)).

---

## Future improvements

- [ ] PDO + prepared statements for all queries  
- [ ] CSRF tokens on forms  
- [ ] Payment gateway (Stripe / PayPal)  
- [ ] Email notifications for orders  
- [ ] Password reset flow  
- [ ] PHPUnit tests + GitHub Actions CI  
- [ ] Docker Compose for local development  

---

## CV description

**E-Commerce Website (Digital Hub)**  
**Technologies:** PHP, MySQL, OOP, jQuery, AJAX, HTML, CSS, JavaScript, Bootstrap 5

- Developed a full-stack e-commerce application with separate **customer storefront** and **admin panel**.
- Implemented product catalog, filtering, session cart, checkout, coupons, and order processing using **PHP** and **MySQL**.
- Used **jQuery** and **AJAX** for dynamic cart updates, checkout, and admin CRUD without full page reloads.
- Built backend logic with **object-oriented PHP**, a data access layer (DAL), and modular entity classes.
- Applied **session-based authentication** and **bcrypt password hashing** for admin and customer accounts.
- Delivered a responsive UI with **Bootstrap 5** and reusable layout components.

---

## License

Educational and portfolio use. Third-party assets (Bootstrap, SB Admin, Font Awesome, etc.) remain under their respective licenses.

---

## Author & links

| | |
|---|---|
| **Name** | Jad Banjak |
| **GitHub** | [github.com/Jad-Banjak](https://github.com/Jad-Banjak) |
| **LinkedIn** | [linkedin.com/in/jadbanjak](https://www.linkedin.com/in/jadbanjak/) |

When publishing, create the repository as **`Jad-Banjak/Ecommerce`** (or update the clone URL above to match your repo name).
