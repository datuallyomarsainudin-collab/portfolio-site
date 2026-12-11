# Plant Nursery Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: plant_nursery_db
Main table: plants

## Setup
1. Place the project folder (`plant-nursery-system`) in the local web server's document root (for example `htdocs` in XAMPP or `www` in Laragon/WAMP).
2. Import `database.sql` using phpMyAdmin or the MySQL command line. It creates the `plant_nursery_db` database, the `plants` table, and 6 fictional sample records.
3. Open `config.php` and set your local credentials and the database name (`$dbName = 'plant_nursery_db';`). The file ships with the common local defaults (`root` with an empty password).
4. Open the local URL below.

## Local URL
http://localhost/plant-nursery-system/index.php

## Features
Create, list, view, edit, delete (with a confirmation page), and case-specific validation:

- All fields are required.
- Quantity must be a whole number greater than or equal to 0 (zero is valid). Decimals and negative numbers are rejected.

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
