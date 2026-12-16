#!/bin/sh
set -e

composer_hash() {
    {
        sha256sum composer.json
        [ -f composer.lock ] && sha256sum composer.lock
    } | sha256sum | awk '{print $1}'
}

# The application is bind-mounted from the host while vendor/ lives in a named
# volume. Make sure all writable directories exist before starting Apache.
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    vendor

# storage/ and bootstrap/cache are bind-mounted from the host, so make sure
# they are owned by the Apache user on every start.
chown -R www-data:www-data storage bootstrap/cache vendor 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache vendor

# Install Composer dependencies into the named vendor volume on first start (or
# when composer.json / composer.lock changes) instead of baking them into the
# image. Run Composer as www-data so files written to the bind-mounted project
# stay owned by the host user.
composer_stamp="vendor/.composer-hash"
current_hash="$(composer_hash)"

if [ ! -f vendor/autoload.php ] || [ ! -f "$composer_stamp" ] || [ "$(cat "$composer_stamp" 2>/dev/null)" != "$current_hash" ]; then
    echo "Installing Composer dependencies into vendor volume..."
    setpriv \
        --reuid=www-data \
        --regid=www-data \
        --clear-groups \
        env COMPOSER_HOME=/tmp/composer \
        composer install --no-interaction --prefer-dist --optimize-autoloader --no-progress
    composer_hash > "$composer_stamp"
    chown -R www-data:www-data storage bootstrap/cache vendor 2>/dev/null || true
    chmod -R ug+rwX storage bootstrap/cache vendor
fi

exec "$@"
