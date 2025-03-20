# Simple Basic Auth for Laravel
This package provides a middleware for **Basic Auth** without using a database

[![Latest Version on Packagist](https://img.shields.io/packagist/v/hryha/laravel-simple-basic-auth.svg)](https://packagist.org/packages/hryha/laravel-simple-basic-auth)
[![Total Downloads](https://img.shields.io/packagist/dt/hryha/laravel-simple-basic-auth.svg)](https://packagist.org/packages/hryha/laravel-simple-basic-auth)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net/)
[![Laravel Version](https://img.shields.io/badge/Laravel-11%2B-brightgreen)](https://laravel.com/)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg)](LICENSE.md)


## Installation
Install the package via Composer:

``` bash
composer require hryha/laravel-simple-basic-auth
```

## Configuration
Configure the credentials by setting `SIMPLE_BASIC_AUTH_CREDENTIALS` in the `.env` file in `json` format

```dotenv
SIMPLE_BASIC_AUTH_CREDENTIALS='{"login1": "pass1", "login2": "pass2"}'
```

## Usage

Access is allowed to all users with the correct credentials
``` php
Route::get('/')->middleware(SimpleBasicAuth::class);
```
Access is allowed only to user `login1`
``` php
Route::get('/')->middleware(SimpleBasicAuth::using(['login1']));
```

## Testing

Run the test:

``` bash
composer test
```
