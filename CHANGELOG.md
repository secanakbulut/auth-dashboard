# changelog

All notable changes to this project. Newest first.

## v0.2 — 2026-04-28

A round of features that had been sitting in branches, released piece by piece.

- Password reset flow with hashed tokens, 60 min expiry, throttled
- Email verification, dashboard now requires a verified email
- Profile page: update name, email, change password
- Active sessions list with revoke per device
- Login activity log, last 5 sign-ins shown on the dashboard
- Account data export (JSON) and account deletion with password confirm
- Light theme with toggle, persisted in localStorage
- /health JSON endpoint and /status HTML page for uptime monitoring
- Terms, privacy and imprint pages, linked in footer
- Feature tests covering register, login, throttling, dashboard, home

## v0.1 — 2026-04-27

First version. Register, log in, log out, dashboard with math captcha and number facts widget.
