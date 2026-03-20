# Web Dev 2 Code Workspace

This repository contains multiple small PHP/JavaScript practice projects for **Web Development 2**.  
Most projects are designed to run locally with **XAMPP (Apache + MySQL/MariaDB)**.

---

## Workspace Overview

| Folder | Purpose | Main Technologies |
|---|---|---|
| `admin_login_system/` | Admin login + protected dashboard + student insert form | PHP, MySQL, HTML, CSS, JavaScript |
| `server_side/` | Online application form with DB insert and table display | PHP (MySQLi + prepared statements), MySQL, HTML |
| `exercise/` | Basic register/login practice pages with DB connection | PHP, MySQL, HTML |
| `assignment 2/` | PHP control-flow and comparison demos | PHP |
| `revision/` | Quick revision scripts in PHP and JavaScript | PHP, JavaScript (Node.js + browser) |

---

## Prerequisites

- Windows with XAMPP installed
- Apache and MySQL services running in XAMPP Control Panel
- PHP support through XAMPP
- Optional: Node.js (to run some JavaScript revision scripts in terminal)

---

## Recommended Local Setup

1. Place this workspace under XAMPP htdocs:
   - `c:\xampp\htdocs\web dev 2 ... code`
2. Start services:
   - Apache
   - MySQL
3. Open phpMyAdmin:
   - `http://localhost/phpmyadmin`
4. Create/import the required databases (details below).

---

## Database Setup

Different folders expect different databases.

### 1) `server_side/` database

- Expected DB name: `web2`
- Expected table: `users`
- Fastest method:
  - Import `server_side/users.sql` in phpMyAdmin.

This SQL file includes table creation, sample records, primary key, and unique email constraint.

### 2) `admin_login_system/` database

- Expected DB name: `college`
- Expected table: `students`
- Connection file: `admin_login_system/db.php`

Create this manually in phpMyAdmin (if not already available). Suggested table:

```sql
CREATE DATABASE IF NOT EXISTS college;
USE college;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  id_number INT NOT NULL,
  gender VARCHAR(10) NOT NULL,
  age INT NOT NULL,
  course VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3) `exercise/` database

- Expected DB name: `firstdb`
- Expected table: `users`
- Connection file: `exercise/connect.php`

Create this manually:

```sql
CREATE DATABASE IF NOT EXISTS firstdb;
USE firstdb;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## How to Run Each Project

### `admin_login_system/`

- Entry page:  
  `http://localhost/web%20dev%202%20...%20code/admin_login_system/index.php`
- Login processing: `login.php`
- Protected page: `admin-dashboard.php`
- Data insert endpoint: `insert_student.php`

**Default admin credentials in code**
- Username: `Admin`
- Password: `Web2class2024`

**Flow**
1. Open login page.
2. Enter admin credentials.
3. On success, session `admin_logged_in` is set.
4. Fill student form and submit to insert into `college.students`.

---

### `server_side/`

- Entry page:  
  `http://localhost/web%20dev%202%20...%20code/server_side/index.php`
- Insert endpoint: `insert.php`
- View page (also included in index): `view.php`

**Flow**
1. Submit first name, last name, email, and gender.
2. Record is inserted with prepared statement.
3. User table is displayed from database.

---

### `exercise/`

- Home page:  
  `http://localhost/web%20dev%202%20...%20code/exercise/index.php`
- Register page: `register.php`
- Login page: `login.php`

**Current behavior**
- Registration inserts username/password into `firstdb.users`.
- Login form posts to `checklogin.php`.

**Important note**
- `checklogin.php` is referenced but not present in this workspace, so login verification is incomplete.

---

### `assignment 2/`

Run these files directly in browser through localhost:

- `equal_to_and_identical_operator.php`  
  Demonstrates `==` vs `===` in PHP.
- `pass_checker.php`  
  Simple pass/fail decision using `if/else`.
- `switch_statement.php`  
  Categorizes student type based on course value with `switch`.

---

### `revision/`

#### PHP scripts (browser/CLI)
- `variables.php` — examples of PHP data types and object creation.
- `array.php` — prints min/max from array.
- `userInput.php` — reads number input and checks even/odd.

> Note: `userInput.php` uses `readline()`, which is typically for CLI usage, not browser execution.

#### JavaScript scripts
- `sort.js` — descending numeric sort.
- `variable.js` — global vs local scope demo.
- `userInput.js` — CLI input with Node.js `readline`.

Run Node scripts from terminal (inside `revision/`):

```bash
node sort.js
node variable.js
node userInput.js
```

---

## File Structure

```text
admin_login_system/
  admin-dashboard.php
  db.php
  index.php
  insert_student.php
  login.php
  scripts.js
  styles.css
assignment 2/
  equal_to_and_identical_operator.php
  pass_checker.php
  switch_statement.php
exercise/
  connect.php
  index.php
  login.php
  register.php
revision/
  array.php
  sort.js
  userInput.js
  userInput.php
  variable.js
  variables.php
server_side/
  config.php
  index.php
  insert.php
  users.sql
  view.php
```

---

## Known Issues / Limitations

- `exercise/login.php` posts to missing `checklogin.php`.
- Some pages use inline/embedded styles and non-semantic HTML formatting (learning-stage code).
- Credentials and SQL values are hardcoded in some scripts.
- Some modules insert raw POST values directly into SQL (not fully secure).

---

## Security Notes (Important)

This workspace appears educational. For production, improve the following:

- Use password hashing (`password_hash`, `password_verify`) instead of plain text.
- Use prepared statements everywhere (some files already do this).
- Validate and sanitize all incoming input consistently.
- Move credentials and secrets to environment variables.
- Add CSRF protection for form submissions.

---

## Suggested Next Improvements

- Add missing `exercise/checklogin.php`.
- Add logout flow for `admin_login_system`.
- Add success/error redirects with user-friendly messages.
- Standardize styles and HTML layout across projects.
- Add a SQL file for the `college` and `firstdb` schemas.

---

## Author / Context

This workspace appears to be coursework/lab practice for PHP, JavaScript, and server-side form handling using XAMPP.
