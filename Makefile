SHELL := /bin/bash
.PHONY: help setup install up down restart shell test

help:
	@echo "Usage:"
	@echo "  make setup     Create Laravel project (run once)"
	@echo "  make install   Install Laravel dependencies"
	@echo "  make up        Start Docker containers"
	@echo "  make down      Stop Docker containers"
	@echo "  make restart   Restart Docker containers"
	@echo "  make shell     Open bash in app container"
	@echo "  make test      Run Laravel tests"
	@echo "  make migrate   Run database migrations"
	@echo "  make fresh     Fresh migrate with seed"

setup:
	@if [ ! -f artisan ]; then \
		composer create-project laravel/laravel . --prefer-dist; \
	fi
	$(MAKE) env

install:
	docker compose run --rm app composer install

up:
	docker compose up -d

down:
	docker compose down

restart:
	docker compose restart

shell:
	docker compose exec app bash

test:
	docker compose exec app php artisan test

migrate:
	docker compose exec app php artisan migrate

fresh:
	docker compose exec app php artisan migrate:fresh --seed

env:
	@if [ ! -f .env ]; then \
		cp .env.example .env; \
		echo ".env created from .env.example"; \
	fi
