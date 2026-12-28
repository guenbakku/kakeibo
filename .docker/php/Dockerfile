# Stage 1: Build PHP extensions
FROM php:8.5-apache AS builder

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        $PHPIZE_DEPS; \
    docker-php-ext-install -j"$(nproc)" \
        mysqli \
        pdo_mysql; \
    pecl install xdebug; \
    docker-php-ext-enable xdebug; \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Stage 2: Runtime image (PHP + Apache + Composer + Node.js/Yarn)
FROM php:8.5-apache AS runtime

LABEL author="guenbakku"

# Install runtime tools
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        git \
        unzip \
        zip; \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Install Node.js (NodeSource 26.x) and Yarn
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        ca-certificates \
        curl; \
    curl -fsSL https://deb.nodesource.com/setup_26.x | bash -; \
    apt-get install -y --no-install-recommends nodejs; \
    npm install --global yarn; \
    npm cache clean --force; \
    apt-get purge -y --auto-remove curl; \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /root/.npm

# Copy built PHP extensions & ini configs (including xdebug) from builder
COPY --from=builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/

# Copy Composer directly from the official image
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Enable Apache mod_rewrite
RUN a2enmod rewrite
