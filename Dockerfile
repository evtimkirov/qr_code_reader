FROM php:8.3-cli

# Install system deps (Imagick + Ghostscript)
RUN apt-get update && apt-get install -y \
    libmagickwand-dev \
    ghostscript \
    unzip \
    git \
    && docker-php-ext-install bcmath \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Workdir
WORKDIR /app

# Fix a problem with the XML library
RUN sed -i 's/<policy domain="coder" rights="none" pattern="PDF" \/>/<policy domain="coder" rights="read|write" pattern="PDF" \/>/' /etc/ImageMagick-6/policy.xml || true

# Install PHP deps
COPY composer.json /app/
RUN composer install --no-interaction --prefer-dist

# Copy project files
COPY . /app

CMD ["php", "read_barcodes.php"]
