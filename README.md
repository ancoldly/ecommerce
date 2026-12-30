# Laravel E-commerce

A server-rendered online store with a customer storefront and an admin area, built with Laravel 10, Blade and Tailwind CSS.

For a REST version of the same idea, see [backend_laravel_ecommerce](https://github.com/ancoldly/backend_laravel_ecommerce).

## Features

**Customers**

- Browse and search products by category and view product details
- Choose sizes and manage a cart
- Check out with discount codes and a choice of payment method
- Track orders, request cancellation and review products
- Edit their profile, read the blog and message the store

**Admins**

- Manage nested menu categories, products and users
- Accept or delete orders
- Manage discounts, homepage slides and blog posts
- Read reviews and answer customer messages

## Tech stack

PHP 8.1+, Laravel 10, Blade, Tailwind CSS 3, Vite 4, Swiper, CKEditor 5, MySQL

## Getting started

```bash
git clone https://github.com/ancoldly/ecommerce.git
cd ecommerce
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database, set the `DB_*` values in `.env`, then run:

```bash
php artisan migrate
npm run dev
```

In a second terminal:

```bash
php artisan serve
```

Open `http://localhost:8000/home`. There is no page at `/`.

### Creating an admin

Register an account, then change its role in the database:

```sql
UPDATE users SET role = 'admin' WHERE email = 'you@example.com';
```

## Project structure

```text
app/Http/Controllers/
├── Admin/      # Catalogue, orders and content management
├── Auth/       # Registration and login
└── Users/      # Storefront, cart, checkout and messages
resources/views/
├── Admin/
├── Auth/
└── Pages/      # Storefront pages
public/script/  # Client-side scripts
```

## Limitations

This is a learning project. Checkout trusts the total sent by the browser, so recalculate it on the server before taking real orders.
