#!/bin/bash

composer install # instala as bibliotecas do php

php artisan key:generate

# php artisan migrate
# php artisan db:seed
php artisan migrate:fresh --seed

npm install --save-dev vite

npm run build
