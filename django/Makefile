APP_PORT ?= 8000

.PHONY: up down logs restart shell migrate seed build

up: ## Levanta la app (build + arranque) en http://localhost:$(APP_PORT)
	docker compose up --build -d
	@echo ""
	@echo "  Django corriendo en http://localhost:$(APP_PORT)"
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
	docker compose exec web sh

migrate: ## Corre migraciones manualmente
	docker compose exec web python manage.py migrate

seed: ## Recarga el usuario admin y datos de ejemplo
	docker compose exec web python manage.py seed
