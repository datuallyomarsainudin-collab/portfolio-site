# Club Member Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: club_member_db
Main table: members

## Setup
1. Place the project folder (`club-member-system`) in the local web server's document root (for example `htdocs` in XAMPP or `www` in Laragon/WAMP).
2. Import `database.sql` using phpMyAdmin or the MySQL command line. It creates the `club_member_db` database, the `members` table, and 6 fictional sample records.
3. Open `config.php` and set your local credentials and the database name (`$dbName = 'club_member_db';`). The file ships with the common local defaults (`root` with an empty password).
4. Open the local URL below.

## Local URL
http://localhost/club-member-system/index.php

## Features
Create, list, view, edit, delete (with a confirmation page), and case-specific validation:

- All fields are required.
- Email is validated with `filter_var($email, FILTER_VALIDATE_EMAIL)`.
- Membership Level must be a whole number from 1 to 4 (dropdown in HTML, checked again in PHP).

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
