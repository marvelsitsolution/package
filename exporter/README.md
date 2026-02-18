# Simplify exporting into CSVs

Export any query into CSV easily

## Installation

You can install the package via composer:

```bash
composer require saiashirwadinformatia/exporter
```
You can publish the config file with:

```bash
php artisan vendor:publish --tag="exporter-config"
```

This is the contents of the published config file:

```php
return [
    // temporarily save generated CSV
    'disk' => env('EXPORTER_DISK', 's3'),
    // delete the generated CSV after minutes defined as below
    'csv_available_for' => env('EXPORTER_CSV_AVAILABLE_FOR', 15),
];

```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="exporter-views"
```

## Usage

```php
use SaiAshirwadInformatia\Exporter\Facades\Exporter;
use App\Models\Contact;

$query = Contact::query()->select(['created_at', 'name', 'mobile', 'email'])->latest();
Exporter::filename('contacts')
            ->columns(['Added On', 'Name', 'Mobile', 'Email'])
            ->query($query)
            ->fields(fn (Contact $contact) => [
                $contact->created_at->timezone('Asia/Kolkata')->toDateTimeString(),
                $contact->name,
                $contact->mobile,
                $contact->email
            ])
            ->to([
                [
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email
                ]               
            ])
            ->cc([])
            ->queue(); // Queue method adds the export into background Job
```

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Credits

- [Sai Ashirwad Informatia](https://github.com/SaiAshirwadInformatia)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
