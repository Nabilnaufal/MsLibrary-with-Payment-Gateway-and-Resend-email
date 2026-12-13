<div align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="310" alt="Laravel Logo">

  <h1>LibraryMS - Library System</h1>

  <p>
    A Laravel-based library management application for managing books, categories, members,
    loans, returns, overdue reminders, and VIP membership upgrades.
  </p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
    <img src="https://img.shields.io/badge/Vite-7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  </p>
</div>

---

## Table of Contents

- [About the Project](#about-the-project)
- [Key Features](#key-features)
- [User Roles](#user-roles)
- [Tools and Technologies](#tools-and-technologies)
- [Payment and Email Integration](#payment-and-email-integration)
- [How to Run](#how-to-run)
- [Environment Configuration](#environment-configuration)
- [Brief Structure](#brief-structure)
- [Notes](#notes)

## About the Project

LibraryMS is a web-based library system. The project is built with Laravel, but the application's contents are specific to library needs: admins can manage the book collection and loan transactions, members can view a personal dashboard, history, and a digital member card, and upgrade to VIP through Midtrans.

At a high level, this application handles:

- Book data, categories, stock, covers, shelf locations, and publisher information.
- Member data with active or suspended status.
- Multi-book loans within a single transaction.
- Book returns with a condition of `good`, `damaged`, or `lost`.
- Overdue calculation and fines based on application settings.
- Email reminders for members who are late returning books.
- Free and VIP memberships.
- VIP upgrade payments using Midtrans Snap.
- Email delivery using Resend as the main SMTP replacement.

## Key Features

<details open>
<summary><strong>Library Admin</strong></summary>

- Admin dashboard.
- Book CRUD complete with cover upload.
- Book category CRUD.
- Book filtering and search by title, author, ISBN, status, and category.
- Member management, including suspending and activating members.
- Book loan transaction entry.
- Book stock validation before a loan.
- Loan limit based on member type:
  - Free follows the `max_books` setting.
  - VIP can borrow up to 10 books.
- Book returns and automatic stock updates if the book isn't lost.
- Overdue page for viewing late returns.
- Overdue email reminders to a single member or all late members.
- Activity log of book, category, and loan changes.
- Application settings such as library name, loan duration, fines, and auto suspend.

</details>

<details open>
<summary><strong>Member</strong></summary>

- Register, login, logout, email verification, forgot password, and password reset.
- Member dashboard.
- View currently borrowed books.
- View loan history.
- Change profile and password.
- View the digital member card.
- Download the member card as a PDF using Browsershot.
- View membership plans.
- Upgrade to VIP through Midtrans Snap.

</details>

<details>
<summary><strong>Super Admin</strong></summary>

- Super admin dashboard.
- Create new admins or super admins.
- Enable and disable admins.
- Delete regular admins.
- View activity/analytics.

</details>

## User Roles

| Role | Main Access |
| --- | --- |
| `member` | Member dashboard, member card, history, active loans, profile, VIP upgrade |
| `admin` | Admin dashboard, books, categories, loans, members, overdue, activity, settings |
| `superadmin` | All admin access plus admin management and analytics |

> After logging in, the `/dashboard` route automatically redirects the user to the dashboard for their role.

## Tools and Technologies

<table>
  <tr>
    <td align="center" width="120">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" width="52" alt="Laravel"><br>
      <strong>Laravel 12</strong>
    </td>
    <td>Main framework for routing, MVC, auth, migrations, queues, mail, and Eloquent ORM.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" width="52" alt="PHP"><br>
      <strong>PHP 8.2+</strong>
    </td>
    <td>The backend language used by the application.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" width="52" alt="Database"><br>
      <strong>Database</strong>
    </td>
    <td>The default example configuration uses SQLite, but Laravel can also use MySQL/MariaDB via `.env`.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" width="52" alt="Tailwind CSS"><br>
      <strong>Tailwind CSS</strong>
    </td>
    <td>UI styling for Blade views, with help from the <code>@tailwindcss/forms</code> plugin.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vitejs/vitejs-original.svg" width="52" alt="Vite"><br>
      <strong>Vite</strong>
    </td>
    <td>Frontend build tool for Laravel CSS and JavaScript assets.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/alpinejs/alpinejs-original.svg" width="52" alt="Alpine.js"><br>
      <strong>Alpine.js</strong>
    </td>
    <td>Lightweight frontend interactions.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" width="52" alt="Node.js"><br>
      <strong>Node.js</strong>
    </td>
    <td>Runs frontend dependencies, Vite, Puppeteer, and asset builds.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://raw.githubusercontent.com/veritrans/logo/master/logo/Midtrans%20Logo/midtrans_logo.svg" width="86" alt="Midtrans"><br>
      <strong>Midtrans</strong>
    </td>
    <td>Payment gateway for VIP membership upgrades using Midtrans Snap.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://cdn.simpleicons.org/resend/000000" width="52" alt="Resend"><br>
      <strong>Resend</strong>
    </td>
    <td>The application's main mailer. Used as an SMTP replacement for sending emails.</td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://avatars.githubusercontent.com/u/7535935?s=120&v=4" width="52" alt="Spatie"><br>
      <strong>Browsershot</strong>
    </td>
    <td>Generates member card PDFs from Blade/HTML, with help from Puppeteer.</td>
  </tr>
</table>

## Payment and Email Integration

### Midtrans

This project already uses Midtrans through the `midtrans/midtrans-php` package.

The flow used:

1. The member opens the plans page.
2. The member clicks upgrade to VIP.
3. The application creates a transaction `VIP-{user_id}-{timestamp}` worth `Rp89.000`.
4. Laravel requests a `snap_token` from Midtrans.
5. The frontend opens Midtrans Snap sandbox.
6. Midtrans sends a notification to the endpoint:

```txt
POST /midtrans/membership/notification
```

If the transaction status is successful, the user type changes from `free` to `vip`.

### Resend

This project already uses `resend/resend-laravel`.

In `config/mail.php`, the default mailer points to:

```env
MAIL_MAILER=resend
```

Resend is used for sending application emails, including overdue reminders. So email doesn't depend on the main SMTP, as long as `RESEND_API_KEY` is filled in.

## How to Run

Make sure you have installed:

- PHP 8.2 or newer.
- Composer.
- Node.js and npm.
- A SQLite/MySQL/MariaDB database.

Clone or open the project folder, then run:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

If using SQLite:

```bash
touch database/database.sqlite
php artisan migrate --seed
```

If using MySQL/MariaDB, change the database configuration in `.env`, then run:

```bash
php artisan migrate --seed
```

Run the application for development:

```bash
composer run dev
```

Or run the server and Vite separately:

```bash
php artisan serve
npm run dev
```

Access the application at:

```txt
http://127.0.0.1:8000
```

## Environment Configuration

Add or adjust the following values in `.env`:

```env
APP_NAME=LibraryMS
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite

MAIL_MAILER=resend
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="${APP_NAME}"
RESEND_API_KEY=fill_in_resend_api_key

MIDTRANS_SERVER_KEY=fill_in_midtrans_server_key
MIDTRANS_CLIENT_KEY=fill_in_midtrans_client_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

For Midtrans sandbox mode, the Snap script used is at:

```txt
https://app.sandbox.midtrans.com/snap/snap.js
```

## Brief Structure

```txt
app/Http/Controllers/Admin        Controller for admin features
app/Http/Controllers/Member       Controller for member features
app/Http/Controllers/SuperAdmin   Controller for super admin features
app/Mail                          Overdue reminder emails
app/Models                        Application data models
app/Observers                     Automatic activity log
database/migrations               Database table structure
database/seeders                  Initial application seeders
resources/views                   Blade views for the UI
routes/web.php                    Main application routes
config/services.php               Midtrans and Resend configuration
config/mail.php                   Mailer configuration
```

## Notes

- The default seeder creates the user `test@example.com` with the password `password`.
- The user from the default seeder has the `member` role.
- An `admin` or `superadmin` account needs to be created yourself, for example via the database, tinker, or the superadmin feature if a superadmin account already exists.
- Because the `User` model uses `MustVerifyEmail`, some dashboard routes require a verified email.
- Downloading the member card uses Browsershot and Puppeteer, so the server environment needs to support Chromium/Puppeteer.

---

<div align="center">
  <strong>LibraryMS</strong><br>
  A Laravel library system with Midtrans, Resend, Tailwind CSS, and a multi-role dashboard.
</div>
