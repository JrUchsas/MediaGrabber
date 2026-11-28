# Stage 1: Build Vite frontend assets and provide Node binary for yt-dlp JS challenges
FROM node:22-bookworm-slim AS frontend

WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
RUN npm ci
COPY resources ./resources
RUN npm run build


# Stage 2: PHP 8.2 + Apache + FFmpeg + Python + yt-dlp
FROM php:8.2-apache

# Install PHP extensions safely (automatically skips built-in ones)
COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_sqlite mbstring xml zip bcmath

# Install system dependencies, FFmpeg, Python, and yt-dlp with EJS/impersonation extras
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    ffmpeg \
    python3 \
    python3-pip \
    && pip3 install --no-cache-dir --break-system-packages --upgrade "yt-dlp[default]" \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Provide Deno (default yt-dlp JS runtime) and Node.js for YouTube JS n-sig challenges
COPY --from=denoland/deno:bin /deno /usr/local/bin/deno
COPY --from=frontend /usr/local/bin/node /usr/local/bin/node

# Enable Apache mod_rewrite and point DocumentRoot to Laravel's public/ directory
RUN a2enmod rewrite headers \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

# Configure PHP runtime limits for media downloads and streaming
RUN printf 'memory_limit = 256M\nmax_execution_time = 180\nupload_max_filesize = 64M\npost_max_size = 64M\n' > /usr/local/etc/php/conf.d/mediagrabber.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy application source
COPY . .

# Copy built Vite assets from stage 1
COPY --from=frontend /app/public/build ./public/build

# Install production PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Normalize line endings and make startup script executable
RUN sed -i 's/\r$//' docker/start.sh && chmod +x docker/start.sh

ENV APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=sqlite \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=database \
    LOG_CHANNEL=stderr \
    YT_DLP_PATH=/usr/local/bin/yt-dlp \
    FFMPEG_PATH=/usr/bin

EXPOSE 10000

CMD ["/var/www/html/docker/start.sh"]
