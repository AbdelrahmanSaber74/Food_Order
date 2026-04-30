<div align="center">

# 🍽️ Gourmet Express
### Enterprise-Grade Multi-Vendor Food Ordering Platform

*Connecting Customers, Restaurants, and Drivers through a unified, secure, and scalable ecosystem*

<br/>

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.0-38BDF8?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Stripe](https://img.shields.io/badge/Stripe-Payments-635BFF?style=for-the-badge&logo=stripe&logoColor=white)](https://stripe.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E?style=for-the-badge)](LICENSE)

<br/>

[Features](#-features) • [Architecture](#-architecture) • [Installation](#-installation) • [API](#-api-reference) • [Security](#-security) • [Testing](#-testing)

</div>

---

## 📖 Overview

**Gourmet Express** is a high-performance, production-ready multi-vendor food delivery marketplace built with **Laravel 12**. It provides a complete ecosystem for customers to discover and order food, restaurant owners to manage their operations, and drivers to handle deliveries — all orchestrated through a powerful admin dashboard.

The platform is engineered with **Clean Architecture principles**, applying the Service Layer + Repository Pattern to ensure a maintainable, testable, and scalable codebase ready for enterprise deployment.

---

## ✨ Features

<table>
<tr>
<td width="50%">

### 🛒 Customer Experience
- Browse multi-vendor restaurant menus
- Advanced food filtering (category, price range, search, sort)
- Session-based shopping cart
- Smart coupon system (percentage & fixed discounts)
- **Stripe Checkout** online payments
- **5% cashback** auto-credited to digital wallet
- Real-time order status tracking
- Saved delivery addresses management
- Food & restaurant reviews
- Favorite foods for quick re-order
- In-app support ticket system
- Multi-language interface

</td>
<td width="50%">

### 🖥️ Admin Control Center
- Live dashboard: revenue, orders, customers, restaurants
- 7-day interactive sales chart
- Full CRUD for categories, foods, restaurants, coupons
- Order lifecycle management & status updates
- Sales reports & financial analytics
- Restaurant commission tracking
- Comprehensive audit log (every action recorded)
- User & role management

</td>
</tr>
<tr>
<td width="50%">

### 🏪 Restaurant Owner
- Dedicated owner dashboard
- Own restaurant & menu management
- Order visibility for their restaurant
- Commission & payout foundation

</td>
<td width="50%">

### 🚗 Driver Operations
- View assigned orders (Ready & Out for Delivery)
- Update delivery status per order
- Route-ready order information

</td>
</tr>
</table>

---

## 🏗️ Architecture

Gourmet Express follows a strict **separation of concerns** — controllers are thin entry points, all business logic lives in the Service Layer, and data access is abstracted through Repositories.

```
app/
│
├── 📁 Enums/                       # Type-safe PHP 8.1 Enums
│   ├── OrderStatus.php             # Pending → Accepted → Preparing → Ready → Delivered
│   ├── UserRole.php                # admin | owner | driver | customer
│   ├── CouponType.php              # percentage | fixed
│   └── RefundStatus.php            # pending | approved | rejected
│
├── 📁 Services/                    # ⭐ All business logic lives here
│   ├── FoodOrderService.php        # Order placement, coupon calculation, cashback
│   ├── WalletService.php           # Cashback credit, refund credit, debit
│   ├── InvoiceService.php          # Idempotent invoice generation (single source)
│   ├── FileUploadService.php       # Centralized file upload via Storage facade
│   ├── ReportService.php           # Dashboard stats & sales data with caching
│   └── FinanceService.php          # Commission calculation, refund processing
│
├── 📁 Repositories/                # Data access abstraction
│   ├── BaseRepository.php          # Generic CRUD (find, create, update, delete)
│   ├── FoodRepository.php          # Filter, search, featured foods with caching
│   └── CategoryRepository.php     # Active/featured categories with caching
│
├── 📁 Http/
│   ├── Controllers/
│   │   ├── Admin/                  # Admin panel (thin — delegate to services)
│   │   ├── Api/                    # REST API with API Resources
│   │   ├── Driver/                 # Driver order management
│   │   ├── Frontend/               # Customer-facing pages
│   │   └── Owner/                  # Restaurant owner dashboard
│   ├── Requests/                   # Form Request validation per operation
│   │   └── Admin/                  # Admin-specific requests
│   └── Resources/                  # API Resources (FoodResource, OrderResource...)
│
├── 📁 Events/                      # Domain events
│   ├── OrderPlaced.php
│   └── OrderStatusUpdated.php
│
├── 📁 Listeners/                   # React to events asynchronously
│   ├── ProcessPaymentListener.php
│   └── SendOrderNotificationListener.php
│
├── 📁 Jobs/                        # Queued background tasks
│   ├── ProcessOrderPayment.php     # Invoice generation + commission calculation
│   └── SendOrderNotification.php  # Customer status notifications
│
├── 📁 Policies/                    # Fine-grained resource authorization
│   ├── OrderPolicy.php             # view | update | cancel
│   ├── FoodPolicy.php              # manage (admin or restaurant owner)
│   ├── RestaurantPolicy.php        # manage (owner of THIS restaurant only)
│   ├── ReviewPolicy.php            # create | delete
│   └── UserPolicy.php             # update (self or admin)
│
└── 📁 Providers/
    └── AppServiceProvider.php      # Policies + Events + Rate Limiters registered here
```

### Data Flow

```
HTTP Request
    │
    ▼
Form Request (validation + authorization)
    │
    ▼
Controller (thin — receive, delegate, respond)
    │
    ▼
Service Layer (business logic)
    │          │
    ▼          ▼
Repository   Events dispatched
(data)          │
                ▼
            Queued Jobs
            (async processing)
```

---

## 🗄️ Database Schema

| Table | Description |
|-------|-------------|
| `users` | All roles: admin, owner, driver, customer |
| `restaurants` | Multi-vendor restaurant profiles |
| `categories` | Food categories (featured & active flags) |
| `foods` | Menu items with pricing, images, restaurant FK |
| `orders` | Order lifecycle with status, customer info, totals |
| `invoices` | Auto-generated invoice per paid order |
| `coupons` | Discount codes (percentage/fixed, expiry, usage limit) |
| `wallet_transactions` | Credit/debit ledger per user |
| `reviews` | Food & restaurant ratings |
| `favorites` | User ↔ Food bookmarks |
| `addresses` | Saved customer delivery addresses |
| `refunds` | Refund records linked to orders |
| `support_tickets` | Customer support requests |
| `delivery_zones` | Geographic delivery fee configuration |
| `settings` | Key-value app configuration (cached) |
| `audit_logs` | Full action history: who, what, when, from where |

> **31 migrations** total. All main entities support **Soft Deletes** — data is never permanently lost.

---

## 🚀 Installation

### Requirements

| Requirement | Version |
|-------------|---------|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js | 18+ |
| Database | SQLite (dev) / MySQL 8+ / PostgreSQL 15+ |

### Step-by-Step Setup

```bash
# 1. Clone the repository
git clone https://github.com/AbdelrahmanSaber74/Food_Order.git
cd Food_Order

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Set up environment
cp .env.example .env
php artisan key:generate

# 5. Database setup (SQLite for quick start)
touch database/database.sqlite
php artisan migrate

# 6. Create storage symlink for uploaded images
php artisan storage:link

# 7. Build frontend assets
npm run build
```

### Start Development Server

```bash
# Starts: Laravel server + Queue worker + Log monitor + Vite (all in one)
composer run dev
```

> App available at **http://localhost:8000**

---

## ⚙️ Environment Variables

```env
# ── Application ─────────────────────────────────────────
APP_NAME="Gourmet Express"
APP_ENV=production
APP_DEBUG=false           # Always false in production!
APP_URL=https://yourdomain.com

# ── Database ─────────────────────────────────────────────
DB_CONNECTION=mysql       # sqlite | mysql | pgsql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gourmet_express
DB_USERNAME=root
DB_PASSWORD=

# ── Stripe Payments ──────────────────────────────────────
STRIPE_KEY=pk_live_...
STRIPE_SECRET=sk_live_...
STRIPE_WEBHOOK_SECRET=whsec_...   # Required for webhook verification

# ── Queue & Cache ────────────────────────────────────────
QUEUE_CONNECTION=redis    # Use redis in production
CACHE_STORE=redis         # Use redis in production

# ── Redis (production) ───────────────────────────────────
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# ── Mail ─────────────────────────────────────────────────
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@gourmetexpress.com"
MAIL_FROM_NAME="Gourmet Express"
```

---

## 📡 API Reference

All API endpoints are prefixed with `/api/v1` and rate-limited to **60 requests/minute** per user/IP.

### 🌍 Public Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| `GET` | `/api/v1/foods` | Paginated list of active foods | ❌ |
| `GET` | `/api/v1/foods/{id}` | Single food item with category | ❌ |
| `GET` | `/api/v1/categories` | All active food categories | ❌ |

### 🔐 Authenticated Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| `GET` | `/api/user` | Current authenticated user info | ✅ Sanctum |

### 🔔 Webhooks

| Method | Endpoint | Description | Rate Limit |
|--------|----------|-------------|------------|
| `POST` | `/api/webhooks/stripe` | Stripe payment events | 100/min |

#### Stripe Webhook Verification
Every incoming webhook is verified using **HMAC-SHA256** against `STRIPE_WEBHOOK_SECRET` with replay attack protection (requests older than 5 minutes are rejected).

#### API Response Format
```json
{
  "data": {
    "id": 1,
    "title": "Classic Burger",
    "price": "12.99",
    "image_url": "https://yourdomain.com/storage/images/burger.jpg",
    "featured": true,
    "active": true,
    "category": {
      "id": 2,
      "title": "Burgers"
    }
  }
}
```

---

## 🔒 Security

| Layer | Implementation |
|-------|---------------|
| **Webhook Security** | HMAC-SHA256 verification + 5-min replay protection |
| **Rate Limiting** | Login: 5/min · API: 60/min · Webhook: 100/min |
| **Authorization** | Laravel Policies (Order, Food, Restaurant, Review, User) |
| **Role Middleware** | `CheckRole` guards admin / owner / driver routes |
| **Mass Assignment** | Explicit `$fillable` on all 18 models |
| **Validation** | Dedicated Form Request classes for every write operation |
| **Soft Deletes** | Users, Foods, Categories, Restaurants, Orders, Coupons |
| **Audit Logging** | Every create/update/delete logged: user, IP, model, changes |
| **CSRF Protection** | Laravel default CSRF middleware on all web routes |
| **SQL Injection** | Eloquent parameterized queries throughout |
| **Session Security** | HTTP-only cookies, SameSite policy |

---

## 🧪 Testing

```bash
# Run the full test suite
php artisan test

# Run a specific file
php artisan test tests/Feature/OrderTest.php

# Run with verbose output
php artisan test --verbose
```

### Test Coverage

| Test File | Scenarios Covered |
|-----------|------------------|
| `AuthTest` | Register, login, wrong password, logout |
| `OrderTest` | Place order, status update, guest redirect, cart auth protection |
| `FoodOrderCalculationTest` | Percentage coupon, fixed coupon, no coupon, invalid coupon code |
| `WalletTest` | Cashback credit after order, refund wallet credit |
| `RestaurantOwnerTest` | Role-based access to owner dashboard, unauthorized rejection |
| `WebhookTest` | Valid HMAC signature, invalid signature → 403, missing header → 403 |

> Tests use **in-memory SQLite** + `RefreshDatabase` — no test data leaks between runs.

---

## 📁 Project Structure

```
Food_Order/
├── app/
│   ├── Enums/
│   ├── Events/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Api/
│   │   │   ├── Driver/
│   │   │   ├── Frontend/
│   │   │   └── Owner/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Jobs/
│   ├── Listeners/
│   ├── Models/              # 18 Eloquent models
│   ├── Notifications/
│   ├── Policies/
│   ├── Providers/
│   ├── Repositories/
│   └── Services/
├── database/
│   ├── factories/           # OrderFactory, CouponFactory, RestaurantFactory...
│   └── migrations/          # 31 migrations
├── resources/
│   └── views/
│       ├── admin/
│       ├── driver/
│       ├── frontend/
│       └── layouts/
├── routes/
│   ├── web.php              # All web routes (Frontend + Admin + Driver + Owner)
│   └── api.php              # REST API + Stripe webhook
└── tests/
    └── Feature/
```

---

## 🗺️ Roadmap

- [ ] Redis integration for cache & queue (production config)
- [ ] Real-time order tracking via WebSockets (Laravel Echo + Pusher)
- [ ] Driver mobile API (REST endpoints for native app)
- [ ] PDF invoice download
- [ ] Email & SMS notifications
- [ ] Restaurant analytics page for owners
- [ ] Multi-currency support

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch: `git checkout -b feature/amazing-feature`
3. Commit your changes: `git commit -m 'Add amazing feature'`
4. Push to the branch: `git push origin feature/amazing-feature`
5. Open a Pull Request

---

## 📄 License

This project is open-sourced under the [MIT License](LICENSE).

---

<div align="center">

Built with ❤️ by **Abdelrahman Saber**

⭐ **Star this repo** if you find it useful!

</div>
