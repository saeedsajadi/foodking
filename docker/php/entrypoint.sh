#!/bin/sh
set -e

# storage/ is bind-mounted from the host, so make sure Laravel's writable
# directories exist and are owned by the Apache user on every start.
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache

exec "$@"
