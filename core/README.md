# Starter package to work on Sai Ashirwad Informatia projects

The reusable components to be used across projects built at Sai Ashirwad Informatia

## Installation

You can install the package via composer:

```bash
composer require saiashirwadinformatia/core
```

Run below install commands for core package

```bash
php artisan vendor:publish --tag="core-migrations"
php artisan vendor:publish --tag="core-config"
# Run the core install all command if you wish to install everything
php artisan sai:core-install --all

# Run this command if you only require Media
php artisan sia:core-install --media

# Verify the migrations that are recently published
# Make changes in relations if any of the column is not required
# Run the migrations that are being generated
php artisan migrate
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="core-views"
```

## Vite Config

```js
export default defineConfig({
    // ....

    resolve: {
        alias: {
            '@core': 'vendor/saiashirwadinformatia/core/resources',
            '@livewire-tables':'vendor/saiashirwadinformatia/livewire-tables/resources'
        }
    }
}
```

## Credits

- [Sai Ashirwad Informatia](https://github.com/SaiAshirwadInformatia)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
