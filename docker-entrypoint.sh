#!/usr/bin/env bash
set -e

cd /var/www/html

# Pastikan folder storage & cache bisa ditulis oleh Apache (www-data)
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Buat symlink storage jika belum ada
php artisan storage:link --force || true

# Jalankan migration DULU agar tabel cache & sessions terbentuk di melodi_db
php artisan migrate --force

# Baru bersihkan & rebuild cache setelah tabel tersedia
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan seeder hanya jika RUN_SEED=true di Environment Render
if [ "${RUN_SEED}" = "true" ]; then
    php artisan db:seed --force
fi

# Sesuaikan port Apache dengan variabel PORT dari Render (default 10000)
PORT_TO_USE="${PORT:-10000}"
sed -ri -e "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -ri -e "s/:80/:${PORT_TO_USE}/g" /etc/apache2/sites-available/*.conf

# Jalankan Apache di foreground
exec apache2-foreground