#!/bin/sh
set -e

# node_modules lives in a named volume created by Docker as root. Give it to the
# host user and drop privileges so files written to the bind-mounted project
# (for example public/build or public/hot) stay owned by the host user.
mkdir -p node_modules /tmp/node-home
chown -R "${WWWUSER:-1000}:${WWWGROUP:-1000}" node_modules /tmp/node-home

export HOME=/tmp/node-home
export npm_config_cache=/tmp/node-home/.npm
export NPM_HASH="$({
    sha256sum package.json
    [ -f package-lock.json ] && sha256sum package-lock.json
} | sha256sum | awk '{print $1}')"

exec setpriv \
    --reuid="${WWWUSER:-1000}" \
    --regid="${WWWGROUP:-1000}" \
    --clear-groups \
    sh -c '
        set -e
        if [ ! -x node_modules/.bin/vite ] || [ ! -f node_modules/.package-hash ] || [ "$(cat node_modules/.package-hash)" != "$NPM_HASH" ]; then
            npm install --no-audit --no-fund --no-package-lock
            printf "%s" "$NPM_HASH" > node_modules/.package-hash
        fi
        exec "$@"
    ' sh "$@"
