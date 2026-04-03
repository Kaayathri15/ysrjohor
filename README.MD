# 🚀 Project Setup Guide

## 📦 Prerequisites

Make sure you have installed:

* PHP 8.3+
* Composer
* MySQL
* Node.js & npm

---

## ⚙️ Installation Steps

### 1. Clone the repository (specific branch)

```bash
git clone --branch kaayathri-dev --single-branch git@gitlab.com:webhaus-digital/ysr-v2.git
cd ysr-v2/Foundation
```

---

### 2. Install dependencies

```bash
composer install
```

---

### 3. Setup environment file

```bash
cp .env.example .env
php artisan key:generate
```

---

### 4. Configure environment

Update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ysr2
DB_USERNAME=root
DB_PASSWORD=
```

---

### 5. Create database

```bash
mysql -u root -p
```

```sql
CREATE DATABASE ysr2;
```

---

### 6. Clear config cache

```bash
php artisan config:clear
php artisan cache:clear
```

---

### 7. Run migrations and seeders

```bash
php artisan migrate:fresh --seed
```

---

### 8. Start development server

```bash
php artisan serve
```

Visit:

```
http://127.0.0.1:8000
```

---

## ⚡ Optional (Frontend)

If the project includes frontend assets:

```bash
npm install
npm run dev
```

---

## 🧠 Notes

* Ensure MySQL is running:

```bash
brew services start mysql
```

* Do NOT use SQLite (project uses MySQL-specific schema)

* For local development:

```env
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

---

## 🔐 Troubleshooting

### Database connection error

* Verify MySQL is running
* Check `.env` credentials

### Wrong database driver (SQLite issue)

```bash
php artisan config:clear
```

### Class not found

```bash
composer dump-autoload
```

---
