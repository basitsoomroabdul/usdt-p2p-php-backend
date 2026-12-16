# USDT P2P Marketplace — PHP + MySQL starter

This is a local-development starter matching the supplied dark navy / gold dashboard reference.

## Requirements
- PHP 8.1+
- MySQL 5.7+ or MariaDB
- XAMPP (Apache + MySQL)
- PHP extensions: PDO, pdo_mysql, openssl

## Install on XAMPP
1. Extract this folder into `C:\xampp\htdocs\usdt-p2p`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Create database `usdt_p2p`, then import `database/schema.sql`.
5. Edit `config/config.php` and set DB credentials. Default XAMPP values are root / blank password.
6. Open `http://localhost/usdt-p2p/public/setup_admin.php` once to create the first admin.
7. Delete `public/setup_admin.php` immediately after the admin is created.
8. Visit `http://localhost/usdt-p2p/public/register.php`.

## Important configuration
- Set `APP_URL` to `http://localhost/usdt-p2p/public`.
- Change `APP_KEY` to a long random secret before any deployment.
- Set `ALLOW_DEMO_MANUAL_REVIEW` to true only for local testing.
- Add real deposit addresses only after configuring a trusted custody/blockchain provider and independently verifying its webhook signatures.
- Do not credit deposits from screenshots or user-submitted transaction hashes alone.
- This starter intentionally does not claim to perform live blockchain verification or real payouts.

## Included
- Registration, login, logout, session protection
- User dashboard matching the supplied design direction
- Company-managed Buy USDT order requests
- Sell USDT requests and reserved-balance accounting
- TRC20 / BEP20 network selection
- Internal ledger and transaction history
- Referral code capture and fixed referral bonus posting by admin
- Admin order review for deposits and sell payouts
- JSON API examples under `public/api/`

## Production checklist
Use HTTPS, a non-root database account, secure session cookie settings, CSRF protection, rate limiting, audit monitoring, backups, and a professional security review. Obtain legal/compliance advice for the jurisdictions where the service will operate.
