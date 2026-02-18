<?php

namespace SaiAshirwadInformatia\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $groupClass = config('core.models.group');
        $saiGroup = $groupClass::updateOrCreate([
            'name' => 'Sai Ashirwad Informatia',
        ]);
        $userClass = config('core.models.user');
        $userClass::updateOrCreate([
            'email' => 'rohan@saiashirwad.com',
        ], [
            'name' => 'Rohan Sakhale',
            'password' => bcrypt(app()->environment('local') ? 'Secret#123' : Str::random(40))
        ]);

        if (config('core.modules.companies')) {
            $industryClass = config('core.models.industry');
            $industry = $industryClass::updateOrCreate([
                'name' => 'Software',
            ], [
                'description' => '',
            ]);
            $companyClass = config('core.models.company');
            $companyClass::updateOrCreate([
                'domain' => 'sai',
            ], [
                'name' => 'Sai Ashirwad Informatia',
                'industry_id' => $industry->id,
            ]);
        }
        if (config('core.modules.projects')) {
            $projectClass = config('core.models.project');
            $companyClass = config('core.models.company');
            $landingPageTypes = config('core.enums.landing_page_type');

            $projectClass::updateOrCreate([
                'slug' => 'sai',
            ], config('core.modules.companies') ? [
                'name' => 'Sai Ashirwad Informatia',
                'company_id' => $companyClass::latest()->value('id'),
                'group_id' => $saiGroup->id,
                'settings' => [
                    'landing_page' => array_key_first($landingPageTypes::toArray() ?? []) ?? '',
                    'form_title' => 'Sai Ashirwad Informatia',
                    'seo_title' => 'Sai Ashirwad Informatia',
                    'seo_description' => '',
                    'default_reporting' => array_key_first(config('core.enums.reporting_columns')::toArray() ?? []) ?? '',
                ]
            ] : [
                'name' => 'Sai Ashirwad Informatia',
                'group_id' => $saiGroup->id,
                'settings' => [
                    'landing_page' => array_values($landingPageTypes::toArray())[0] ?? ''
                ]
            ]);
        }
        $this->call([
            IndustriesSeeder::class,
            MimeSeeder::class,
        ]);
    }
}
