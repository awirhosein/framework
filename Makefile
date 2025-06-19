serve:
	php -S localhost:8000 -t public

up:
	docker compose up -d
	${MAKE} serve

down:
	docker compose down

restart:
	${MAKE} down
	${MAKE} up