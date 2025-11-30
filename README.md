# Laravel Action Maker

[![Latest Version on Packagist](https://img.shields.io/packagist/v/haykel/laravel-action-maker.svg?style=flat-square)](https://packagist.org/packages/haykel/laravel-action-maker)
[![Total Downloads](https://img.shields.io/packagist/dt/haykel/laravel-action-maker.svg?style=flat-square)](https://packagist.org/packages/haykel/laravel-action-maker)
[![Tests](https://img.shields.io/github/actions/workflow/status/HaykelRekik/laravel-action-maker/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/HaykelRekik/laravel-action-maker/actions)

A Laravel package to generate Action classes with automatic transaction handling, custom namespaces, and Pest test generation.

## Features

- **Transactions by Default**: Automatically wraps logic in `DB::transaction` (configurable)
- **Smart Naming**: Auto-appends configurable suffixes (e.g., `CreateUser` → `CreateUserAction`)
- **Folder Support**: Easily organize actions into subfolders via `--folder`
- **Test Generation**: Generates a corresponding Pest unit test with `--with-test`
- **Customizable**: Publishable stubs and configuration
- **Laravel 10, 11, & 12**: Works with modern Laravel versions
- **PHP 8.1+**: Supports PHP 8.1, 8.2, and 8.3

## Installation

You can install the package via composer:

```bash
composer require haykel/laravel-action-maker
```

The package will automatically register itself via Laravel's package auto-discovery.

### Publish Configuration (Optional)

To customize the default behavior, publish the configuration file:

```bash
php artisan vendor:publish --tag=action-maker-config
```

This will create `config/action-maker.php` where you can customize:
- Default namespace for actions
- Class suffix
- Transaction behavior
- Test generation preferences

### Publish Stubs (Optional)

To customize the generated code templates:

```bash
php artisan vendor:publish --tag=action-maker-stubs
```

This will publish `stubs/action.stub` and `stubs/pest.stub` to your project root.

## Usage

### Basic Action

```bash
php artisan make:action CreateUser
```

**Result:** `app/Actions/CreateUserAction.php`

```php
<?php

namespace App\Actions;

use Illuminate\Support\Facades\DB;

class CreateUserAction
{
    public function execute()
    {
        return DB::transaction(function () {
            // TODO: Implement action logic here

            return true;
        });
    }
}
```

### With Subfolder

```bash
php artisan make:action UpdateProfile --folder=User/Profile
```

**Result:** `app/Actions/User/Profile/UpdateProfileAction.php`

### Without Transactions

```bash
php artisan make:action SendNotification --no-transaction
```

**Result:** Creates action without the `DB::transaction` wrapper.

### With Pest Test

```bash
php artisan make:action DeleteUser --with-test
```

**Result:**
- `app/Actions/DeleteUserAction.php`
- `tests/Unit/Actions/DeleteUserActionTest.php`

### Combined Options

```bash
php artisan make:action ProcessPayment --folder=Billing/Payment --with-test --no-transaction
```

## Configuration

The `config/action-maker.php` file contains the following options:

```php
return [
    // Default namespace (relative to App\)
    'namespace' => 'Actions',

    // Suffix automatically appended to class names
    'class_suffix' => 'Action',

    // Wrap execute() in DB::transaction by default
    'use_transactions' => true,

    // Generate Pest tests by default (even without --with-test)
    'generate_tests' => false,
];
```

## Testing

This package includes comprehensive Pest tests. To run the tests:

```bash
composer install
composer test
```

For test coverage report:

```bash
composer test-coverage
```

## Development Setup

If you want to contribute or modify this package locally:

1. Clone the repository:
```bash
git clone https://github.com/HaykelRekik/laravel-action-maker.git
cd laravel-action-maker
```

2. Install dependencies:
```bash
composer install
```

3. Run tests:
```bash
composer test
```

### Testing in a Local Laravel Project

To test the package in a local Laravel project before publishing:

1. In your Laravel project's `composer.json`, add a local repository:
```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../laravel-action-maker"
        }
    ]
}
```

2. Require the package:
```bash
composer require haykel/laravel-action-maker:@dev
```

3. Test the commands:
```bash
php artisan make:action TestAction
php artisan make:action AnotherAction --with-test --folder=User
```

## Troubleshooting

### Composer Dependency Conflicts

If you encounter dependency conflicts during installation, ensure your Laravel project meets the minimum requirements:
- PHP ^8.1|^8.2|^8.3
- Laravel ^10.0|^11.0|^12.0

The package uses `illuminate/support` and `illuminate/contracts` to ensure maximum compatibility.

### Generated Classes Not Found

Run composer autoload dump after generating new classes:
```bash
composer dump-autoload
```

## Credits

- [Haykel Rekik](https://github.com/HaykelRekik)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.