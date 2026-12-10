#!/bin/bash
set -e

# build composer image
docker build -f build/Dockerfile.composer -t composer build

# install php dependencies
docker run --rm --interactive --tty --user $(id -u):$(id -g) --volume $PWD:/app composer install

# start apache webserver with php module and mariadb
docker compose build --pull
docker compose up -d
