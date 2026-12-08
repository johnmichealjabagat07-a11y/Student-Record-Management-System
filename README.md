# Student Record Management System

A responsive PHP MVC application for school administrators to maintain student records. The system uses plain PHP 8.2+, PDO, MySQL/MariaDB, Bootstrap 5, and a small custom CSS/JavaScript layer. Student data and dashboard statistics are read from the database; no sample records are hard-coded.

## Project objectives

- Centralize student demographic records in a MySQL database.
- Provide a straightforward dashboard and searchable student directory.
- Support validated create, read, update, and delete workflows.
- Demonstrate a maintainable MVC structure using plain PHP.

## Technologies

- PHP 8.2 or newer
- MySQL 8+ or MariaDB
- PDO MySQL driver
- HTML5, CSS3, JavaScript
- Bootstrap 5.3 (loaded from jsDelivr CDN)
- Apache and XAMPP for local development

## Features

- Database-backed student totals and male/female counts.
- Recent student list and complete responsive student register.
- Search by first name or last name.
- Add, edit, and delete students. Deletion is a CSRF-protected POST and asks for confirmation.
- Required field, allowed sex, length, real calendar date, and future birth-date validation.
- Escaped HTML output, prepared SQL statements, session CSRF tokens, and generic error responses.
- Responsive navigation and forms for mobile, tablet, and desktop.

## MVC structure

The front controller at `public/index.php` starts the session and dispatches requests through `app/core/App.php`. Controllers handle route-level input and responses, models perform database work, and views render the interface. `app/core/Database.php` provides the shared PDO connection; configuration values can be overridden with environment variables.

```text
app/
  controllers/       Home and Students request handlers
  core/              Router, autoloading, configuration, PDO and MVC helpers
  models/             Student database operations
  views/
    layouts/          Shared header, navigation and footer
    students/         Student list and create/edit forms
    errors/           Not-found and safe server-error pages
database/
  school_db.sql       Database and students table definition
public/
  assets/css/         Responsive application styling
  assets/js/          Mobile navigation and delete confirmation
  .htaccess           Apache front-controller rewriting
  index.php           Application front controller
```

The `app/` and `database/` directories are protected from direct web requests by their `.htaccess` files. For the strongest deployment boundary, configure Apache's document root to the project's `public/` directory.

## XAMPP installation and database setup

1. Install XAMPP with PHP 8.2+ and MySQL/MariaDB. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Place this project under `C:\xampp\htdocs`. Keep `public/` as the web entry point.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/school_db.sql` using the **Import** tab. This creates `school_db` and the required `students` table.
5. Ensure the PHP `pdo_mysql` extension is enabled in the active `php.ini`, then restart Apache if you changed it.
6. Confirm Apache has `mod_rewrite` enabled and permits `.htaccess` overrides (`AllowOverride All`) for this directory.

### Database credentials

The default connection is `localhost:3307`, database `school_db`, username `root`, and an empty password, matching this workspace's XAMPP MySQL configuration. For standard XAMPP setups using port `3306`, set `SRMS_DB_PORT=3306`. No credentials are placed in the public directory. You can override the connection with `SRMS_DB_HOST`, `SRMS_DB_PORT`, `SRMS_DB_NAME`, `SRMS_DB_USER`, and `SRMS_DB_PASSWORD` in the PHP/Apache process environment before starting Apache.

## Run the application

Browse to the project's `public/` directory. The router derives its base path from the current URL, so this works when the project folder is renamed. With the requested folder name, the URL is:

**http://localhost/student-record-system/public/**

In this provided workspace, the folder is named `Student Record Web System`, so the corresponding URL is:

**http://localhost/Student%20Record%20Web%20System/public/**

Bootstrap and Bootstrap Icons are served by jsDelivr, so an internet connection is needed for those third-party presentation assets. The application and database operations run locally.

## Routes

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/` | Dashboard |
| GET | `/students` | Student list and optional `?search=` |
| GET, POST | `/students/create` | Add a student |
| GET, POST | `/students/update/{id}` | Edit a student |
| POST | `/students/delete/{id}` | Delete a student |

## Testing

### Automated checks

From the project directory, check PHP syntax with:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

The browser workflows below require Apache, MySQL/MariaDB, the `pdo_mysql` extension, and the imported SQL schema.

### Manual functional checklist

1. Open the dashboard and verify the counts match `SELECT sex, COUNT(*) FROM students GROUP BY sex;`.
2. Add a student with required and optional fields; confirm it appears in the recent list and directory.
3. Search using a first name and a last name; clear the search and confirm the full list returns.
4. Edit a student, save, and verify the updated values.
5. Delete a student and confirm the browser prompt; verify the row is gone. Cancel once to verify it remains.
6. Submit missing required fields, an unsupported sex value, an impossible date, and a future birth date; check helpful validation errors and confirm no row is created.
7. Try the application at desktop and mobile widths; check navigation, tables, and forms.
8. Request a missing student ID and confirm the application displays a not-found page.

## Group members

1. Member 1: ______________________________
2. Member 2: ______________________________
3. Member 3: ______________________________
4. Member 4: ______________________________
5. Member 5 (optional): ____________________

## Notes

- This project intentionally has no login/logout because authentication was not part of the specified feature set.
- Application errors are written to the PHP error log; raw exception details are not shown in the browser.
