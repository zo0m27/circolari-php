# Circolari PHP

A school PHP/MySQL web application for managing school circulars, users, roles, and PDF uploads.

## Features

- Login with role-based access
- Admin panel for user management
- Circular upload and listing
- MySQL schema for users and circulars
- Basic responsive styling with PHP, SQL, HTML, and CSS

## Tech Stack

- PHP
- MySQL / MariaDB
- HTML / CSS

## Database Setup

Import the schema from `db.sql`, then create users from the admin area.

The database connection reads optional environment variables:

```text
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=circolari
```

No real user passwords, private database dumps, or uploaded circular PDFs are stored in this public version.
