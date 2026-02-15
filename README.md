# FoodFusion

FoodFusion is a PHP/MySQL learning project that demonstrates user registration, a secure login flow with lockout protection, and a set of culinary-themed pages for recipes, resources, and community sharing.

## Getting started

1. Create the database:
   ```bash
   mysql -u root -p -e "CREATE DATABASE foodfusion"
   mysql -u root -p foodfusion < database/schema.sql
   mysql -u root -p foodfusion < database/seed.sql
   ```
2. Configure credentials in `app/config/config.php` or via the `DB_DSN`, `DB_USER`, and `DB_PASS` environment variables.
3. Serve the public directory with PHP's built-in server:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Visit `http://localhost:8000` to explore the site. If you are using XAMPP and the
   project lives in a subdirectory (for example, `http://localhost/foodfusion/public`),
   the `base_url` helper will keep CSS/JS links working automatically.

## Features
- User registration with password hashing
- Login with lockout after three failed attempts for three minutes
- Homepage hero, news feed, events carousel, and Join Us pop-up
- Recipe collection, community cookbook submissions, and contact form
- Downloadable culinary and educational resources
- Cookie consent banner and privacy/cookie pop-ups

## Testing ideas
Use the included forms to validate happy paths and lockout behaviour. A sample set of recipes and cookbook posts is loaded via `database/seed.sql`.
