# Travel Package Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: travel_package_db
Main table: packages

## Setup
1. Place the project folder (`travel-package-system`) in the local web server's document root (for example `htdocs` in XAMPP or `www` in Laragon/WAMP).
2. Import `database.sql` using phpMyAdmin or the MySQL command line. It creates the `travel_package_db` database, the `packages` table, and 6 fictional sample records.
3. Open `config.php` and set your local credentials and the database name (`$dbName = 'travel_package_db';`). The file ships with the common local defaults (`root` with an empty password).
4. Open the local URL below.

## Local URL
http://localhost/travel-package-system/index.php

## Features
Create, list, view, edit, delete (with a confirmation page), and case-specific validation:

- All fields are required.
- Price must be a number greater than or equal to 0 with at most two decimal places; it is displayed with two decimals.
- Available Seats must be a whole number greater than or equal to 0 (zero is valid).

## Files
| File | Purpose |
| --- | --- |
| config.php | Database settings and the PDO connection (`$pdo`) |
| index.php | Lists all records with Add New, View, Edit, and Delete links |
| create.php | Add-new form with PHP validation and a prepared INSERT |
| view.php | Shows every field of one record |
| edit.php | Pre-filled form with PHP validation and a prepared UPDATE |
| delete.php | Confirmation page; deletes only after a POST confirmation |
| database.sql | Schema plus sample data |
| README.md | These setup instructions |
