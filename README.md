# Club Member Information System

A basic CRUD system for managing club member details using HTML, PHP, MySQL, and PDO.

## Project files

- `config.php` - PDO database connection, shared page functions, and CSS styles.
- `index.php` - Lists all club members.
- `create.php` - Adds a new member.
- `view.php` - Displays the complete details of one member.
- `edit.php` - Updates an existing member record.
- `delete.php` - Deletes a member after POST confirmation.
- `database.sql` - Creates the database and members table, with three fictional sample records.
- `README.md` - Setup instructions.

## Setup instructions

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `club-member-system` folder into `C:\xampp\htdocs\`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Select the **Import** tab.
5. Choose `database.sql` from this project folder and click **Import** or **Go**.
6. Open `config.php` and check the host, database name, username, and password. Default XAMPP settings are usually `localhost`, `club_member_db`, `root`, and a blank password.
7. Open this address in your browser:

   `http://localhost/club-member-system/index.php`

## Validation rules

- All five form fields are required.
- Member number: maximum 30 characters.
- Full name: maximum 100 characters.
- Email: maximum 100 characters and validated in PHP using `filter_var($email, FILTER_VALIDATE_EMAIL)`.
- Interest group: maximum 100 characters.
- Membership level must be a whole number from 1 to 4. PHP checks the submitted value against the four allowed values.

## CRUD functions

- **Create:** Add New Member.
- **Read:** View the member list and individual details.
- **Update:** Edit contact details, interest group, or membership level without creating a new record. The same ID is retained.
- **Delete:** Delete only after pressing the confirmation button.

The project uses prepared statements for submitted database values and escapes displayed values with `htmlspecialchars()`.
