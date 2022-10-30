.PHONY: help dev-compose init-dev-container

.DEFAULT_GOAL = help

## production-like docker-compose helper
prod-compose: require-ARGS
	docker-compose -f docker/docker-compose.yml ${ARGS}

## production-like (with db from dev) docker-compose helper
prod-dev-db-compose: require-ARGS
	docker-compose -f docker/docker-compose.yml --env-file=docker/.env.dev-db ${ARGS}

## developer docker-compose helper
dev-compose: require-ARGS
	docker-compose -f docker/dev/docker-compose.yml ${ARGS}

## enter app container for prod docker-compose config
enter-prod-container:
	docker exec -it web-api /bin/bash

## enter app container for developer docker-compose config
enter-dev-container:
	docker exec -it web-api-php-apache-dev /bin/bash

## init dev PHP container
init-dev-container:
	docker exec -it web-api-php-apache-dev /bin/bash -c \
		"composer install; \
		 php artisan migrate --seed; \
		 chmod 777 -R storage"

require-%:
	@if [ "${${*}}" = "" ]; then \
	        echo "ERROR: Environment variable not set: \"$*\""; \
	        exit 1; \
	fi

## Show help screen.
help:
	@echo "Please use \`make <target>' where <target> is one of\n\n"
	@awk '/^[a-zA-Z\-_0-9]+:/ { \
		helpMessage = match(lastLine, /^## (.*)/); \
		if (helpMessage) { \
			helpCommand = substr($$1, 0, index($$1, ":")); \
			helpMessage = substr(lastLine, RSTART + 3, RLENGTH); \
			printf "%-30s %s\n", helpCommand, helpMessage; \
		} \
	} \
	{ lastLine = $$0 }' $(MAKEFILE_LIST)
