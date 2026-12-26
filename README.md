# Uday Kumar — Developer Portfolio

A responsive PHP + Bootstrap 5 portfolio with a premium navy-blue and gold visual theme.

## Requirements
- PHP 8.1+
- MySQL / MariaDB
- Apache (XAMPP is suitable)
- Internet connection for Bootstrap, Bootstrap Icons and Google Fonts CDN assets

## Local setup with XAMPP
1. Copy this folder into `C:\xampp\htdocs\`.
2. Rename the folder to `uday-portfolio` if needed.
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `database/schema.sql`.
6. Copy `config/database.example.php` to `config/database.php`.
7. Update the database username/password in `config/database.php`.
8. Open `http://localhost/uday-portfolio/`.

## Important configuration
If you use a different folder name, update `BASE_URL` in `includes/bootstrap.php`.

Update your LinkedIn URL in `includes/footer.php` and `contact.php`.
Edit `config/projects.php` to add accurate project descriptions and URLs.
Do not publish private client information, credentials or screenshots without permission.

## GitHub
The local `config/database.php` is excluded by `.gitignore`. Commit `config/database.example.php`, never real credentials.

## Contact form
The form stores messages in the `contact_messages` table using PDO prepared statements and a CSRF token. For production hosting, use a non-root database account, HTTPS, backups and spam protection.
