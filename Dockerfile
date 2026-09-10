FROM node:22 AS frontend

WORKDIR /usr/src/myapp

COPY package*.json ./

RUN npm install

COPY resources ./resources
COPY vite.config.js ./

RUN npm run build


FROM php:8.5-cli

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /usr/src/myapp

COPY . .

RUN composer install

COPY --from=frontend /usr/src/myapp/public/build ./public/build

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0"]
