<?php

namespace SaiAshirwadInformatia\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\LazyCollection;

class IndustriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Storage::disk('s3')->getClient()->registerStreamWrapper();
        $industryClass = config('core.models.industry');

        LazyCollection::make(function () {
            $handle = fopen('s3://pixpro/industries.csv', 'r');
            while (($line = fgetcsv($handle, 4096)) !== false) {
                yield $line;
            }

            fclose($handle);
        })->skip(1)
            ->chunk(1000)
            ->each(
                fn(LazyCollection $chunk) => $chunk->each(
                    fn($row) => $industryClass::updateOrCreate(["name" => $row[0]])
                )
            );
    }
}
