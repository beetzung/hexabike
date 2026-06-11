.PHONY: up down restart setup logs wp shell open destroy

export PATH := /usr/local/bin:/opt/homebrew/bin:$(PATH)
ifneq (,$(wildcard $(HOME)/.colima/default/docker.sock))
export DOCKER_HOST := unix://$(HOME)/.colima/default/docker.sock
endif

up:
	docker compose up -d

down:
	docker compose down

restart: down up

setup:
	@chmod +x bin/setup.sh bin/wp.sh
	@./bin/setup.sh

logs:
	docker compose logs -f wordpress

wp:
	@./bin/wp.sh $(ARGS)

shell:
	docker compose exec wordpress bash

open:
	@./bin/open.sh

# Usuwa kontenery i wolumeny (świeża instalacja WP)
destroy:
	docker compose down -v
