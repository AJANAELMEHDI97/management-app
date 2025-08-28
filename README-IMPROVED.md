# Nassima Management App — Improved build

## Quick setup (Ubuntu 22.04 + Plesk or bare VM)

1) PHP 8.2 with extensions:
   php8.2 php8.2-fpm php8.2-cli php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-mysql php8.2-gd
2) In project root:
```bash
composer install --no-dev -o
cp .env.example .env
php artisan key:generate
# Update DB credentials in .env
php artisan migrate --seed
php artisan storage:link
```
3) Web server:
- DocumentRoot -> public/
- If using Nginx: enable index.php and pass PHP to php8.2-fpm

4) Useful routes:
- `/` -> Dashboard (auth)
- `/login` -> Login
- `/projects` -> Projects list
- `/health` -> JSON health check