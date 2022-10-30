# update source code
git pull origin decouple

# install PHP dependencies
export COMPOSER_HOME='/tmp/composer'
composer install --no-dev --optimize-autoloader

# restart queues
php artisan -v queue:restart

# update database
php artisan migrate --force