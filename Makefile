serve:
	php -S localhost:8000 -t public

up:
	docker compose up -d
	make serve

down:
	docker compose down

restart:
	make down
	make up
