# Panda Cafe

A simple cafe ordering website made with PHP and MySQL. Users can sign up, log in, order food and drinks, buy accessories, and get an order email.

## Features

- Sign up and log in
- Order menu items from the dashboard
- Buy accessories from the products page
- View and remove items in My Orders
- Submit an order and get a confirmation email
- Every submitted order is saved in the database

## Not finished yet

- Contact page
- Settings page
- Dark mode
- Responsive design
- Profile management

## What you need

- PHP 8 or newer
- MySQL or MariaDB
- A Gmail account with 2-Step Verification (only for order emails)

## How to set it up

1. Download or clone this project.
2. Import the database. Open phpMyAdmin, click Import, and choose `database/panda_cafe.sql`. You can also run this in a terminal:
   ```
   mysql -u root -p < database/panda_cafe.sql
   ```
3. Copy `components/model/config.example.php` and name the copy `components/model/config.php`.
4. Open `config.php` and fill in your own details:
   - `db`: your MySQL user and password. On XAMPP the user is `root` and the password is empty.
   - `mail`: your Gmail address and a Gmail App Password.
5. Run the site (see below).
6. Open `register.php` and create an account.

## How to get a Gmail App Password

1. Go to your Google Account and open Security.
2. Turn on 2-Step Verification.
3. Open App passwords and create one named "Panda Cafe".
4. Copy the 16 letters into `password` in `config.php`.

Do not use your normal Google password.

## How to run it

With XAMPP: put the project folder inside `htdocs`, start Apache and MySQL, then go to `http://localhost/your-folder-name/register.php`.

With the PHP built-in server: open a terminal in the project folder and run:

```
php -S localhost:8000
```

Then go to `http://localhost:8000/register.php`.

## Important

`config.php` holds your passwords. It is listed in `.gitignore` so it does not get uploaded. Never remove it from `.gitignore` and never commit it.

## Folders

- `database/` has the SQL file for the tables and menu prices
- `components/model/` has the database, login check, and email code
- `pages/` has the pages you see after logging in
- `css/`, `js/`, `img/` have the styles, scripts, and pictures
- `PHPMailer/` is the library that sends emails

## Changing menu prices

Prices are stored in the `catalog-table` table in the database. Edit them there, for example in phpMyAdmin. A brand new item also needs its card added to the page.
