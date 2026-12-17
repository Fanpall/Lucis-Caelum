FROM php:8.2-cli

# Install ekstensi & tools yang dibutuhkan Laravel + SQLite
RUN apt-get update && apt-get install -y \
    git unzip curl libsqlite3-dev libzip-dev libonig-dev \
    && docker-php-ext-install pdo pdo_sqlite mbstring zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set folder kerja di server
WORKDIR /var/www/html

# Copy seluruh kode proyek
COPY . .

# Install dependency Laravel tanpa dev package
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Siapkan file SQLite & izin folder storage/bootstrap
RUN mkdir -p database storage/framework/{sessions,views,cache} bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

# Jalankan migrasi & nyalakan server Laravel di port Render (default 10000)
CMD sh -c "php artisan config:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"
