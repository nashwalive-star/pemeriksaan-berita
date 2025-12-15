# Laravel Project

## Requirements

-   PHP >= 8.1
-   Composer
-   Node.js >= 18
-   NPM
-   MySQL
-   XAMPP/LARAGON

---

## Setup Project

### 1. Extract project Masuk ke folder lalu open in terminal ketik

code . lalu enter

---

### 2. Install Backend Dependencies

composer install

---

### 3. Install Frontend Dependencies

npm install

---

### 4. Environment Configuration

copy .env.example .env

Edit .env:
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database_name
DB_USERNAME=root
DB_PASSWORD=

---

### 5. Generate App Key

php artisan key:generate

---

### 6. Run Database Migration

php artisan migrate

Optional with seeder:
php artisan migrate --seed

---

### 7. Storage Link (File Upload)

php artisan storage:link

---

### 8. Build Frontend Assets

For development:
npm run dev

For production build:
npm run build

---

### 9. Run Laravel Server

php artisan serve

Access app:
http://127.0.0.1:8000

---

## Useful Commands

php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

---

## Notes

-   Run storage:link for upload feature
-   Set APP_DEBUG=false on production
