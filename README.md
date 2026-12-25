# Dukkan

A small online shop built with Laravel 12 and Tailwind CSS 4.

- **Shop** (`/`): product grid with category filter, search and a product page.
- **Admin** (`/admin`): dashboard, products, categories, customers and orders (full CRUD).
- Images: products and categories can have an uploaded image (JPG, PNG, WebP or GIF, up to 2 MB).
  Demo data ships with its own pictures in `public/images/seed`.

## Setup

```bash
composer install
npm install

# .env already points at MySQL (database: student_management). Create that database first,
# or change DB_DATABASE in .env to a name you prefer.

php artisan migrate:fresh --seed   # builds the tables and adds demo products, customers and orders
php artisan storage:link           # needed once, so uploaded images are reachable

npm run dev                        # keep this running while you work
php artisan serve
```

For a one-off build instead of `npm run dev`, run `npm run build`.

Run the tests with `php artisan test`.

## Notes

- Orders keep the price a product had when it was ordered, so changing a price later doesn't change old orders.
- A category that still has products, a product that appears in orders, and a customer who has orders can't be deleted.
- The admin area has no login yet.
# d
