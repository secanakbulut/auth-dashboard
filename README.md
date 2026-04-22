# auth dashboard

<p align="center">
  <img src="docs/screenshot.png" width="48%"/>
  <img src="docs/screenshot-2.png" width="48%"/>
</p>
<p align="center">
  <img src="docs/screenshot-3.png" width="60%"/>
</p>

A small Laravel starter that handles the boring part of every web app: register, log in, get to a dashboard. Built it to be a clean base I can drop into a project when I do not want to wire authentication from scratch again.

It also has a small math twist. The register form asks you to solve a basic arithmetic question instead of a usual captcha, and the dashboard runs your account id through a number facts widget. Both are optional touches that can be removed in a few minutes if you do not want them.

## What is included

- Register, log in, log out, with a dashboard route protected by middleware
- Forgot password flow with hashed reset tokens, 60 minute expiry, throttled at 5 per IP per hour
- Math captcha on the register form to keep simple bots out
- Number facts widget on the dashboard: prime check, factors, binary, hex, roman numerals
- Default styling in plain CSS, no build step

## Security choices

Nothing fancy here. Just the things you would expect a real app to do.

- Passwords hashed with bcrypt by Laravel, never stored as plain text
- Login throttled per email and IP, five wrong tries and the user has to wait
- CSRF token enforced on every POST form
- Eloquent ORM with prepared statements, no string-concatenated SQL
- Password rule of at least 8 characters with mixed case and a number
- Session regenerated on login and registration to avoid fixation
- HTTP rate limiting on auth routes via Laravel's `throttle` middleware

## Requirements

- PHP 8.2 or newer
- Composer
- SQLite is the default, so no separate database server needed

## Getting it running

```
git clone https://github.com/secanakbulut/auth-dashboard.git
cd auth-dashboard
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000` and click sign up.

## Where to look in the code

- `app/Http/Controllers/AuthController.php` register, login and logout flow
- `app/Http/Controllers/PasswordResetController.php` forgot and reset password flow
- `app/Http/Controllers/DashboardController.php` the dashboard view data
- `app/Mail/PasswordResetMail.php` the reset email
- `app/Support/MathCaptcha.php` the math captcha generator and checker
- `app/Support/NumberInsights.php` the number facts logic
- `routes/web.php` all routes in one place
- `resources/views/` blade templates
- `public/css/app.css` styling

## Stack

- Laravel 13
- SQLite by default, swap to MySQL or Postgres in `.env`
- Blade for templates, plain CSS for styling

## License

MIT. Use it however you like.
