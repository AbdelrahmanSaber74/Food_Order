# Gourmet Express - Enterprise Food Ordering System

Gourmet Express is a high-performance, multi-vendor food ordering platform built with **Laravel 11**. It transforms the food delivery experience by connecting Customers, Restaurant Owners, and Drivers through a unified, secure, and feature-rich ecosystem.

## 🚀 Key Systems & Features

### 1. Multi-Role Authentication (RBAC)
- **Admin**: Full platform control, restaurant onboarding, and financial reporting.
- **Restaurant Owner**: Dedicated dashboard to manage menu, orders, and restaurant status.
- **Driver**: Real-time order assignment and delivery status management.
- **Customer**: Premium ordering experience with wallet, favorites, and order tracking.

### 2. Operational Excellence
- **Multi-Vendor Engine**: Support for multiple restaurants and branches.
- **Dynamic Menu**: Sizes, extras, and variants with automatic price adjustments.
- **Delivery Zones**: Geographic-based delivery fees and minimum order amounts.
- **Smart Coupon System**: Fixed and percentage-based promotional codes.

### 3. Financial & Loyalty
- **Digital Wallet & 5% Cashback**: Automated loyalty system for customer retention.
- **Stripe Integration**: Secure online payments with webhook verification.
- **Automated Invoicing**: Professional PDF-ready invoices generated upon payment.
- **Commission System**: Automated tracking of platform fees per restaurant.

### 4. Advanced Logistics & Support
- **Live Order Tracking**: API-ready GPS tracking for drivers.
- **Support Ticket System**: In-app customer support and dispute resolution.
- **Audit Logs**: Comprehensive tracking of all administrative actions.
- **Queue System**: Background processing for notifications and financials.

## 🛠 Tech Stack
- **Framework**: Laravel 11
- **Architecture**: Service/Repository Pattern, SOLID Principles
- **Security**: Laravel Sanctum, Role-based Middleware, Audit Logging
- **Database**: MySQL / PostgreSQL
- **Frontend**: Blade Templates, Vanilla CSS Design System

## 📦 Installation
1. Clone the repository: `git clone https://github.com/AbdelrahmanSaber74/Food_Order.git`
2. Install dependencies: `composer install && npm install`
3. Configure environment: `cp .env.example .env` and update database credentials.
4. Run migrations & seeders: `php artisan migrate --seed`
5. Serve the app: `php artisan serve`

## 🛡 Security Features
- **Audit Logs**: Tracks all sensitive admin operations.
- **CSRF & XSS Protection**: Standard Laravel security headers.
- **Stripe Webhook Verification**: Prevents fraudulent payment confirmations.

---
Built with ❤️ by Abdelrahman Saber & Antigravity AI
