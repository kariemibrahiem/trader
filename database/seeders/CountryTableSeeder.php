<?php
namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountryTableSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['code' => '+20', 'name' => ['en' => 'Egypt', 'ar' => 'مصر']],
            ['code' => '+966', 'name' => ['en' => 'Saudi Arabia', 'ar' => 'المملكة العربية السعودية']],
            ['code' => '+971', 'name' => ['en' => 'United Arab Emirates', 'ar' => 'الإمارات العربية المتحدة']],
        ];

        foreach ($countries as $country) {
            Country::create($country); // NOT insert()
        }
    }
}
