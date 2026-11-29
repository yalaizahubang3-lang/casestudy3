# Club Member Information System

Basic HTML, PHP, MySQL, and PDO CRUD application.

## Setup
1. Copy `club-member-system` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin/`.
4. Use the Import tab to import `database.sql`. It creates `club_member_db`, the `members` table, and three fictional sample records.
5. Set the MySQL username and password in `config.php` to the credentials supplied by your instructor. Defaults are `root` and a blank password.
6. Open `http://localhost/club-member-system/index.php`.

## Validation
Email is validated with filter_var($email, FILTER_VALIDATE_EMAIL). Membership level must be 1, 2, 3, or 4.

All changes use POST and prepared statements. Saved values are escaped before display.
