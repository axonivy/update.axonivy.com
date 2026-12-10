# update.axonivy.com

## Installation

Execute the following command in the root directory:

	./up.sh

This installs the composer dependencies and starts a PHP container with Apache2 and a MariaDb container with an empty database.

To update php dependencies, use the composer image that up.sh builds from build/Dockerfile.composer:

	docker run --rm --interactive --tty --user $(id -u):$(id -g) --volume $PWD:/app composer update

## Test

To execute the test execute the following command:

	docker compose exec web ./vendor/bin/phpunit

You also can run specific test suites:

	docker compose exec web ./vendor/bin/phpunit --testsuite unit
	docker compose exec web ./vendor/bin/phpunit --testsuite integration

## Deployment

* Create database and execute the sql scripts in the directory **sql** in order.
* The php application will be deployed automatically via Jenkins.
* You must provide a config file `/../../../../config/update.axonivy.com.php` similar to `src/config/config.php`
 