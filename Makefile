.PHONY: up down build assets test release

WWWUSER ?= $(shell id -u)
WWWGROUP ?= $(shell id -g)
export WWWUSER WWWGROUP

up:
	docker compose up -d --build

down:
	docker compose down

build:
	docker compose build

assets:
	docker compose run --rm node sh -c "npm install && npm run build"

test:
	docker compose exec app php artisan test

release:
	docker compose run --rm node sh -c "npm install && npm run build"
	docker compose run --rm -v "$$PWD":/var/www/html app composer install --no-dev --optimize-autoloader
	tar --exclude=.git --exclude=node_modules --exclude=storage/logs/* --exclude=.env -czf foodking-release.tar.gz .
	@echo "Release artifact: foodking-release.tar.gz"
