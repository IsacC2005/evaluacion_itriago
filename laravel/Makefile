APP_PORT ?= 8001

.PHONY: up down logs restart build shell migrate seed

up: ## Levanta la app en http://localhost:$(APP_PORT)
	docker compose up --build -d
	@echo ""
	@echo "  Laravel corriendo en http://localhost:$(APP_PORT)"
	@echo "  Login: admin@admin.com / password"
	@echo ""

down: ## Detiene y elimina contenedores
	docker compose down

logs: ## Muestra logs en vivo
	docker compose logs -f web

restart: ## Reinicia la app
	docker compose restart web

build: ## Reconstruye la imagen
	docker compose build

shell: ## Abre una shell en el contenedor web
	docker compose exec web bash

migrate: ## Corre migraciones
	docker compose exec web php artisan migrate

seed: ## Recarga admin y datos de ejemplo
	docker compose exec web php artisan db:seed --force
