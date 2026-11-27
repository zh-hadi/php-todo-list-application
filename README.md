# Raw PHP + MySQL Todo App

A small multi-user todo application built with **raw PHP**, **PDO**, **MySQL**, HTML and CSS. No framework or Composer packages are required.

## Features

- User registration and login/logout
- Passwords stored securely with `password_hash()` and checked with `password_verify()`
- Each user sees and manages only their own tasks
- Add, edit and delete tasks on `todolist.php`
- Prepared SQL statements, output escaping, CSRF tokens and session ID regeneration
- Responsive basic CSS design

## Requirements

- PHP 8.0+ (PHP 8.1+ recommended)
- MySQL 5.7+ or MariaDB 10.3+
- PHP PDO MySQL extension enabled

## XAMPP setup (Windows)

1. Extract the ZIP into `C:\\xampp\\htdocs\\raw_php_todo`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open phpMyAdmin: `http://localhost/phpmyadmin`.
4. Select the **Import** tab, choose this project's `database.sql`, and click **Import**.
   - The SQL creates the `raw_php_todo` database and both tables.
5. Open `config/db.php` and confirm your MySQL host, database, username and password. XAMPP defaults are commonly:
   - Host: `localhost`
   - Database: `raw_php_todo`
   - Username: `root`
   - Password: empty
6. Visit `http://localhost/raw_php_todo/register.php`.
7. Register a user, login, and start adding tasks.

## Project structure

```text
raw_php_todo/
├── assets/
│   └── style.css
├── config/
│   └── db.php
├── includes/
│   ├── auth.php
│   ├── footer.php
│   └── header.php
├── database.sql
├── login.php
├── logout.php
├── register.php
├── todolist.php
└── README.md
```

## Database design

### `users`

| Column | Purpose |
|---|---|
| `id` | Primary key |
| `name` | User name |
| `email` | Unique login email |
| `address` | User address |
| `password` | Password hash (never plain text) |
| `created_at` | Registration time |

You requested name, email and address as user information. A `password` column is also required for login; it stores a secure hash, not the original password.

### `tasks`

| Column | Purpose |
|---|---|
| `id` | Primary key |
| `user_id` | Owner; references `users.id` |
| `task` | Task description |
| `created_at` | Creation time |
| `updated_at` | Last update time |

Deleting a user cascades to that user's tasks.

## Important production notes

- Change the database credentials to match your server.
- Use HTTPS in production.
- Keep PHP error display disabled on production and check server logs instead.
- Add rate limiting and email verification before exposing registration publicly.
- Back up your database regularly.

## Page flow

- `register.php` — create account
- `login.php` — login with email and password
- `todolist.php` — list, add, edit and delete the logged-in user's tasks
- `logout.php` — logout securely using a POST request
