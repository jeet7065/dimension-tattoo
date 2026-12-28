FROM php:8.2-apache

# Install required PHP extensions (fileinfo, mbstring, openssl are built-in/enabled; add gd for image checks)
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev \
        libjpeg-dev \
        libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install gd \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

# Allow .htaccess overrides inside /var/www/html
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Copy project files (vendor/ is included; .env is ignored via .gitignore)
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Render provides PORT at runtime (default 80 locally)
ENV PORT=80
EXPOSE 80

CMD sh -c "sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"
