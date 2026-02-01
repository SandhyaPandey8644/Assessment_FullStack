# Movie Database Application

A PHP/MySQL web application for managing movies, genres, and cast members.

## Features
- **CRUD Operations**: Manage Movies, Genres, and Cast members.
- **Search**: 
  - Real-time Ajax autocomplete search.
  - Advanced search with filters (Genre, Year, Rating).
- **Security**: 
  - SQL Injection prevention using PDO Prepared Statements.
  - XSS prevention using output escaping.
- **UI**: Clean, responsive interface with custom CSS.

## Setup Instructions

1.  **Database Setup**:
    -   Open your MySQL client (e.g., phpMyAdmin).
    -   Import the `sql/schema.sql` file. This will create the `movie_db` database and tables.

2.  **Configuration**:
    -   Open `includes/db.php`.
    -   Update the database credentials if necessary (default: `root` user, no password).

3.  **Run**:
    -   Place the project folder in your local server directory (e.g., `htdocs` for XAMPP).
    -   Navigate to `http://localhost/movie_db/index.php`.

## Directory Structure
- `assets/`: CSS, JS, and uploads.
- `includes/`: Common PHP files (header, footer, db connection).
- `sql/`: Database schema.
- `*.php`: Application logic files.

## Login Credentials
(No authentication implemented as per requirements focus on CRUD/Search, but easy to add if needed).
