<?php

namespace SaiAshirwadInformatia\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\LazyCollection;

class MimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Storage::disk('s3')->getClient()->registerStreamWrapper();

        $mimeClass = config('core.models.mime');
        LazyCollection::make(function () {
            $handle = fopen('s3://pixpro/mimes.csv', 'r');
            while (($line = fgetcsv($handle, 4096)) !== false) {
                yield $line;
            }

            fclose($handle);
        })->skip(1)
            ->chunk(1000)
            ->each(fn(LazyCollection $chunk) => $chunk->each(
                fn($row) => $mimeClass::updateOrCreate([
                    "extension" => $row[0]
                ], [
                    "description" => $row[1],
                    'mime' => $row[2]
                ])
            )
        );
    }
}
