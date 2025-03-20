# Simple Basic Auth for Laravel
This package provides a middleware for **Basic Auth** without using a database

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
