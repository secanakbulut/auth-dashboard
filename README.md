# auth dashboard

A small Laravel starter that handles the boring part of every web app: register, log in, get to a dashboard, manage your account. Built it to be a clean base I can drop into a project when I do not want to wire authentication from scratch again.

It also has a small math twist. The register form asks you to solve a basic arithmetic question instead of a usual captcha, and the dashboard runs your account id through a number facts widget.

## The dashboard

<p align="center">
  <img src="docs/dashboard.png" width="48%"/>
  <img src="docs/dashboard-light.png" width="48%"/>
</p>

Dark by default, light theme available via the toggle in the top bar. The choice is persisted in localStorage and applied before first paint, so there is no flash of the wrong theme on reload.

## Features

A short tour, in roughly the order you would meet them:

### Register and log in

<p align="center">
  <img src="docs/register.png" width="48%"/>
  <img src="docs/login.png" width="48%"/>
</p>

Math captcha on the register form. Login is rate limited per email and IP. After a successful login the session id is regenerated to avoid fixation.

### Forgot password

<p align="center">
  <img src="docs/forgot-password.png" width="60%"/>
</p>

Reset tokens are hashed before they hit the database, expire after 60 minutes, and the request endpoint is throttled at 5 per IP per hour. The response is the same whether or not the email exists, so an attacker cannot use this endpoint to enumerate accounts.

### Email verification

After register the user gets an email with a signed verification link. The dashboard route is gated behind the `verified` middleware, so an unverified user is bounced to the verify notice with a resend button.

### Profile and password change

<p align="center">
  <img src="docs/profile.png" width="60%"/>
</p>

Update name and email, change password (current password required, new one must be 8+ chars with mixed case and a digit), email uniqueness check ignores your own user so you can save without changing it.

### Active sessions

<p align="center">
  <img src="docs/sessions.png" width="60%"/>
</p>

The session driver is set to `database`, so each browser/device the user is signed in from shows up as a row. Revoke any one of them. The current device is marked and cannot be revoked from the same screen.

### Recent logins

The dashboard widget on the right shows the last five successful sign-ins for this account, with the rough device label and ip address. Both succeeded and failed attempts are stored in `login_logs` so you have an audit trail if anything looks off.

### Your data

<p align="center">
  <img src="docs/settings-data.png" width="60%"/>
</p>

Download your account data as JSON, or delete your account. Account deletion requires re-entering the current password and is throttled.

### Health and status

<p align="center">
  <img src="docs/status.png" width="60%"/>
</p>

`/health` returns a small JSON document with status, version, db check, and current time, suitable for uptime monitoring. `/status` is the human-readable HTML version of the same.

### Legal pages

<p align="center">
  <img src="docs/legal-terms.png" width="60%"/>
</p>

Terms, privacy and imprint pages, written in plain English, hobby-project framing. Linked in the footer.

## Security choices

Nothing exotic, just doing the obvious things.

- Passwords hashed with bcrypt, never stored as text
- Login throttled per email and IP, five wrong tries and the user waits
- CSRF token on every form
- Eloquent ORM with prepared statements, no string-concatenated SQL
- Password rule: 8+ chars, mixed case, at least one digit
- Session regenerated on login and registration
- Reset tokens hashed before storage, single use, 60 minute TTL
- Email verification before dashboard access
- Account delete requires password confirmation, throttled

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

Open `http://127.0.0.1:8000`.

## Tests

```
php artisan test
```

Feature tests cover register, login, throttling, dashboard auth, home page CTAs, and the number-of-the-day widget.

## Where to look in the code

- `app/Http/Controllers/AuthController.php` register, login, logout
- `app/Http/Controllers/PasswordResetController.php` forgot and reset password
- `app/Http/Controllers/VerificationController.php` email verification
- `app/Http/Controllers/ProfileController.php` profile update and password change
- `app/Http/Controllers/SessionsController.php` active sessions list and revoke
- `app/Http/Controllers/SettingsController.php` data export and account delete
- `app/Http/Controllers/DashboardController.php` dashboard view data
- `app/Http/Controllers/HealthController.php` health and status endpoints
- `app/Models/LoginLog.php` login attempt records
- `app/Support/MathCaptcha.php` the math captcha
- `app/Support/NumberInsights.php` the number facts logic
- `routes/web.php` all routes in one place

## Stack

- Laravel 13
- SQLite by default, swap to MySQL or Postgres in `.env`
- Blade for templates, plain CSS for styling
- Database session driver so the sessions list works

## License

MIT. Use it however you like.
