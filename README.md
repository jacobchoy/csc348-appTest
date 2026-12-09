# Cabin Chatter

A small in-flight social app for CSC348 Coursework 3. Passengers can post, comment, save posts, check the lavatories and see live flight info. Cabin crew (attendants) can edit any post or comment and override lavatory status.

Built with Laravel 11, SQLite and Pico CSS.

## Setup

You need PHP 8.2+ and Composer.

```
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Then open http://localhost:8000

## Demo logins

Password for every account is `123`.

| Role | Email |
|---|---|
| Passenger | passenger@test.test |
| Attendant | attendant@test.test |

## Flight data (optional)

The flight page uses the AviationStack API. Without a key the app still works, it just shows that flight data isn't available. To turn it on, add a free key to `.env`:

```
FLIGHT_DATA_KEY=your-key-here
DEMO_FLIGHT=BA117
```

then run `php artisan config:clear`.

## Tests

```
php artisan test
```

The tests never call the real API.

## Demo content

The seeded posts and comments come from `database/seeders/demo-content.php`, and any images in `database/seeders/images/` get attached to the first few posts. Run `php artisan migrate:fresh --seed` after changing them.
