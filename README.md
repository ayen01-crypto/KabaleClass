KabaleClass

KabaleClass is a PHP-based academic management system prototype for Kabale University.

This repository contains a minimal, runnable scaffold (MVP) with:

- Email-restricted registration/login (@kab.ac.ug only)
- Role-based dashboards (student, lecturer, coordinator)
- Coordinator seed script
- Database schema (MySQL)
- PHPMailer + PDF instructions

Important: This is an MVP scaffold to run on XAMPP (PHP 8+). Follow the setup steps below.

Quick setup (XAMPP on Windows)

1. Copy the project folder into your XAMPP `htdocs` directory (it is already in `C:/xampp/htdocs/Kabale Class`).
2. Copy `config.sample.php` to `config.php` and update DB and SMTP settings.
3. Start Apache and MySQL in XAMPP.
4. Create a database (e.g. `kabaleclass`) and import `sql/schema.sql` using phpMyAdmin or MySQL CLI.
5. Run `php seed.php` once from the project root to create a coordinator account (it will use values from `config.php`).
 6. (Optional) Install Composer dependencies for PHPMailer:
 
    composer require phpmailer/phpmailer
 
 Email setup
 
 - To enable real email sending, install PHPMailer via Composer in the project root:
 
    composer require phpmailer/phpmailer
 
 - Copy `config.sample.php` to `config.local.php` and set SMTP credentials under the `smtp` key. Example values work for a Kabale SMTP server or for Gmail (use app password).
 
 - The system falls back to PHP's `mail()` if PHPMailer isn't available. For reliable delivery, configure SMTP in `config.local.php` and install PHPMailer.

7. Open the site in your browser: `http://localhost/Kabale Class/` (adjust path as needed).

Coordinator seed defaults (you can change these in `config.php`):

- Email: coordinator@kab.ac.ug
- Password: Password123!

 Notes
 
 - This scaffold includes basic validation and role protection but is NOT production hardened.
 - Configure SMTP credentials in `config.php` for email notifications. You can use Gmail for testing (enable app passwords or less secure apps accordingly).
 - For PDF reports, you may use FPDF or TCPDF.

Next steps

- Implement course & lecture management UI (coordinator)
- Implement attendance marking (student)
- Wire PHPMailer for announcement notifications
- Add PDF generation for reports
