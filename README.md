# Study Break Planner

A small Laravel JSON service. Request `/?minutes=50` to get a 10-minute break. Study sessions range from 1 to 240 minutes. Each started block of 25 minutes earns a five-minute break, capped at 30 minutes.

## Run locally

Use PHP 8.3 and Composer. Run `composer install`, then `php -S localhost:8000 -t public`. Run the test suite with `vendor/bin/phpunit`.

## CI pipeline

On pushes and pull requests GitHub Actions checks PHP style with PHP CS Fixer. The test job depends on the style job and installs locked dependencies using Composer's download cache. PHPUnit exercises the planner and HTTP route. Xdebug measures line coverage over app and routes. Coverage below 70% fails the job. The workflow only needs read access to the repository and requires no custom secrets.
