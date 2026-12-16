.PHONY: up down build restart logs shell migrate test assets dev release

WWWUSER ?= $(shell id -u)
WWWGROUP ?= $(shell id -g)
export WWWUSER WWWGROUP

# Start the existing image without rebuilding. Build only when the Dockerfile or
# system packages change using `make build` (or `make up` automatically builds
# once when the image does not exist yet).
up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build

restart:
	docker compose restart app

logs:
	docker compose logs -f app

shell:
	docker compose exec app sh

migrate:
	docker compose exec app php artisan migrate

assets:
	docker compose run --rm node npm run build

dev:
	docker compose --profile dev up node

test:
	docker compose exec app php artisan test

release:
	docker compose run --rm node npm run build
	docker compose run --rm --no-deps --entrypoint "" -v "$$PWD":/release -w /release app composer install --no-dev --optimize-autoloader
	tar --exclude=.git --exclude=node_modules --exclude=storage/logs/* --exclude=.env -czf foodking-release.tar.gz .
	@echo "Release artifact: foodking-release.tar.gz"
