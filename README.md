# Laravel Action Maker

A powerful Artisan command to generate Action classes with automatic transaction handling, custom namespaces, and Pest test generation.

## Features

- **Transactions by Default**: Automatically wraps logic in `DB::transaction` (configurable).
- **Smart Naming**: Auto-appends configurable suffixes (e.g., `CreateUser` -> `CreateUserAction`).
- **Folder Support**: Easily organize actions into subfolders via `--folder`.
- **Test Generation**: Generates a corresponding Pest unit test with `--with-test`.
- **Customizable**: Publishable stubs and configuration.

## Installation

```
composer require haykel/laravel-action-maker
```

## Usage

### Basic Action

```
php artisan make:action CreateUser
```

_Result:_ `app/Actions/CreateUserAction.php` (Assuming default config)

### With Subfolder

```
php artisan make:action UpdateProfile --folder=Profile
```

_Result:_ `app/Actions/Profile/UpdateProfileAction.php`

### Without Transactions

```
php artisan make:action SendNotification --no-transaction
```

_Result:_ Creates action without the `DB::transaction` wrapper.

### With Pest Test

```
php artisan make:action DeleteUser --with-test
```

_Result:_

- `app/Actions/DeleteUserAction.php`
- `tests/Unit/Actions/DeleteUserActionTest.php`

## Configuration

### Publish Config

To change the default namespace, suffix, or transaction behavior:

```
php artisan vendor:publish --tag=action-maker-config
```

### Publish Stubs

To customize the code templates:

```
php artisan vendor:publish --tag=action-maker-stubs
```

## Credits

- [Haykel](https://github.com/HaykelRekik "https://github.com/HaykelRekik")

## License

The MIT License (MIT).