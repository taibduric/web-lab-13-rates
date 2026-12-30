# Kurs — Currency converter

[![CI](https://github.com/taibduric/web-lab-13-rates/actions/workflows/ci.yml/badge.svg)](https://github.com/taibduric/web-lab-13-rates/actions/workflows/ci.yml)

Convert between EUR, USD, GBP and CHF using the latest published Frankfurter rates.
The browser requests `api/rates.php`. PHP fetches the data from Frankfurter and filters unsupported or invalid rates. No API key is required.

## Run locally

With PHP 8.3 and Composer installed, run

```sh
composer install
vendor/bin/phpunit
php -S localhost:8000 -t public
```

Open http://localhost:8000. Tests use local fixtures and require no network.
GitHub Actions checks PHP syntax and runs PHPUnit on pushes to main and on pull requests.

## Deployment

The Dockerfile serves public/ with Apache on the port specified by PORT.
Check `/api/health.php` for the first seven characters of the deployed commit.
