# Parking Permit Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: parking_permit_db
Main table: permits

## Setup
1. Place the project folder (`parking-permit-system`) in the local web server's document root (for example `htdocs` in XAMPP or `www` in Laragon/WAMP).
2. Import `database.sql` using phpMyAdmin or the MySQL command line. It creates the `parking_permit_db` database, the `permits` table, and 6 fictional sample records.
3. Open `config.php` and set your local credentials and the database name (`$dbName = 'parking_permit_db';`). The file ships with the common local defaults (`root` with an empty password).
4. Open the local URL below.

## Local URL
http://localhost/parking-permit-system/index.php

## Features
Create, list, view, edit, delete (with a confirmation page), and case-specific validation:

- All fields are required.
- Dates must be real calendar dates in `YYYY-MM-DD` format (HTML date inputs, checked again in PHP).
- The validity end date must be later than the validity start date. The rule is re-checked on edit.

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
