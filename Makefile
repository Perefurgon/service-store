# Короткие команды для Docker. Рассчитаны на cmd в Windows 11.
# Запуск проекта: make

# Всегда выполнять команды через cmd, даже если в PATH есть sh.exe из Git
SHELL := cmd.exe
.SHELLFLAGS := /c

.PHONY: up down restart logs test fresh shell clean

# Собрать образ, запустить контейнеры и дождаться готовности сайта
up:
	docker compose up -d --build --wait
	@echo Site: http://localhost:8080   phpMyAdmin: http://localhost:8081

# Остановить; данные сохраняются
down:
	docker compose down

restart: down up

# Журнал приложения
logs:
	docker compose logs app

# Тесты: работают в отдельной базе в памяти
test:
	docker compose exec -T app php artisan test

# Вернуть исходные демо-данные (все изменения в базе удалятся)
fresh:
	docker compose exec -T app php artisan migrate:fresh --seed --force

# Командная строка внутри контейнера
shell:
	docker compose exec app bash

# Остановить и удалить базу и загруженные скриншоты
clean:
	docker compose down -v
