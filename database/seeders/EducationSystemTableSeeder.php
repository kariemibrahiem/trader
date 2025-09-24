<?php

namespace Database\Seeders;

use App\Models\EducationSystem;
use Illuminate\Database\Seeder;

class EducationSystemTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $systems = [
            // Egypt
            ['name' => ['en'=>'Egyptian National Education System','ar'=>'النظام التعليمي المصري'], 'country_id' => 1],
            ['name' => ['en'=>'Al-Azhar Education System','ar'=>'نظام التعليم الأزهرى'], 'country_id' => 1],
            ['name' => ['en'=>'International Baccalaureate (IB) in Egypt','ar'=>'البكالوريا الدولية في مصر'], 'country_id' => 1],
            ['name' => ['en'=>'American Curriculum in Egypt','ar'=>'المنهج الأمريكي في مصر'], 'country_id' => 1],
            ['name' => ['en'=>'British Curriculum (IGCSE) in Egypt','ar'=>'المنهج البريطاني (IGCSE) في مصر'], 'country_id' => 1],
            ['name' => ['en'=>'German Schools in Egypt (Deutsche Schulen)','ar'=>'المدارس الألمانية في مصر'], 'country_id' => 1],
            ['name' => ['en'=>'French Education System in Egypt','ar'=>'النظام التعليمي الفرنسي في مصر'], 'country_id' => 1],

            // Saudi Arabia
            ['name' => ['en'=>'Saudi National Education System','ar'=>'النظام التعليمي السعودي'], 'country_id' => 2],
            ['name' => ['en'=>'Islamic Education System','ar'=>'النظام التعليمي الإسلامي'], 'country_id' => 2],
            ['name' => ['en'=>'American Curriculum in Saudi Arabia','ar'=>'المنهج الأمريكي في السعودية'], 'country_id' => 2],
            ['name' => ['en'=>'British Curriculum (IGCSE) in Saudi Arabia','ar'=>'المنهج البريطاني (IGCSE) في السعودية'], 'country_id' => 2],
            ['name' => ['en'=>'International Baccalaureate (IB) in Saudi Arabia','ar'=>'البكالوريا الدولية في السعودية'], 'country_id' => 2],
            ['name' => ['en'=>'Indian Curriculum in Saudi Arabia','ar'=>'المنهج الهندي في السعودية'], 'country_id' => 2],
            ['name' => ['en'=>'Pakistani Education System in Saudi Arabia','ar'=>'النظام التعليمي الباكستاني في السعودية'], 'country_id' => 2],

            // UAE
            ['name' => ['en'=>'UAE National Education System','ar'=>'النظام التعليمي الإماراتي'], 'country_id' => 3],
            ['name' => ['en'=>'American Curriculum in UAE','ar'=>'المنهج الأمريكي في الإمارات'], 'country_id' => 3],
            ['name' => ['en'=>'British Curriculum (IGCSE) in UAE','ar'=>'المنهج البريطاني (IGCSE) في الإمارات'], 'country_id' => 3],
            ['name' => ['en'=>'French Education System in UAE','ar'=>'النظام التعليمي الفرنسي في الإمارات'], 'country_id' => 3],
            ['name' => ['en'=>'International Baccalaureate (IB) in UAE','ar'=>'البكالوريا الدولية في الإمارات'], 'country_id' => 3],
        ];

        foreach ($systems as $system) {
            EducationSystem::create($system); // create() handles the JSON translations
        }
    }
}
