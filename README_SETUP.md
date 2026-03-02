# Project Setup Guide

Follow these steps to set up the project locally with a fresh database and sample data.

## Prerequisites
- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Laragon, XAMPP, or similar local server environment

## Installation Steps

1.  **Clone the repository** (if not already done)
    ```bash
    git clone <repository_url>
    cd frontend-hny-studio
    ```

2.  **Install dependencies**
    ```bash
    composer install
    ```

3.  **Environment Configuration**
    - Copy the example environment file:
      ```bash
      cp .env.example .env
      ```
    - Open `.env` and configure your database settings:
      ```env
      DB_CONNECTION=mysql
      DB_HOST=127.0.0.1
      DB_PORT=3306
      DB_DATABASE=frontend_hny_studio
      DB_USERNAME=root
      DB_PASSWORD=
      ```

4.  **Generate application key**
    ```bash
    php artisan key:generate
    ```

5.  **Database Migration & Seeding**
    Run the following command to create the database structure and populate it with realistic sample data:
    ```bash
    php artisan migrate:fresh --seed
    ```
    *This will create tables for Users, Units (Trail & Jeep), Trips, Orders, and Videos.*

6.  **Storage Link**
    Link the storage directory to make images accessible:
    ```bash
    php artisan storage:link
    ```

7.  **Run the application**
    ```bash
    php artisan serve
    ```
    Visit `http://localhost:8000` in your browser.

## Sample Admin Credentials
- **Email**: `admin@example.com`
- **Password**: `password`
