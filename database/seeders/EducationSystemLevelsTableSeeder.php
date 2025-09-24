<?php

namespace Database\Seeders;

use App\Models\EducationLevel;
use Illuminate\Database\Seeder;

class EducationSystemLevelsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            // ========== Egyptian National Curriculum ==========
            [
                'education_system_id' => 1,
                'name' => ['en' => 'Kindergarten', 'ar' => 'رياض الأطفال'],
                'description' => ['en' => 'Pre-primary education (ages 4-6)', 'ar' => 'التعليم التمهيدي (من 4-6 سنوات)'],
            ],
            [
                'education_system_id' => 1,
                'name' => ['en' => 'Primary Education', 'ar' => 'المرحلة الابتدائية'],
                'description' => ['en' => 'Grades 1-6 (ages 6-12)', 'ar' => 'الصفوف من 1 إلى 6 (من 6-12 سنة)'],
            ],
            [
                'education_system_id' => 1,
                'name' => ['en' => 'Preparatory Education', 'ar' => 'المرحلة الإعدادية'],
                'description' => ['en' => 'Grades 7-9 (ages 12-15)', 'ar' => 'الصفوف من 7 إلى 9 (من 12-15 سنة)'],
            ],
            [
                'education_system_id' => 1,
                'name' => ['en' => 'Secondary Education', 'ar' => 'المرحلة الثانوية'],
                'description' => ['en' => 'Grades 10-12 (ages 15-18)', 'ar' => 'الصفوف من 10 إلى 12 (من 15-18 سنة)'],
            ],

            // ========== Al-Azhar Education System ==========
            [
                'education_system_id' => 2,
                'name' => ['en' => 'Kindergarten', 'ar' => 'رياض الأطفال'],
                'description' => ['en' => 'Pre-primary education with Islamic focus', 'ar' => 'التعليم التمهيدي مع التركيز على العلوم الإسلامية'],
            ],
            [
                'education_system_id' => 2,
                'name' => ['en' => 'Primary Stage', 'ar' => 'المرحلة الابتدائية'],
                'description' => ['en' => 'Grades 1-6 with religious studies', 'ar' => 'الصفوف من 1 إلى 6 مع الدراسات الدينية'],
            ],
            [
                'education_system_id' => 2,
                'name' => ['en' => 'Preparatory Stage', 'ar' => 'المرحلة الإعدادية'],
                'description' => ['en' => 'Grades 7-9 with Islamic sciences', 'ar' => 'الصفوف من 7 إلى 9 مع العلوم الإسلامية'],
            ],
            [
                'education_system_id' => 2,
                'name' => ['en' => 'Secondary Stage', 'ar' => 'المرحلة الثانوية'],
                'description' => ['en' => 'Grades 10-12 with specialization in religious or scientific sections', 'ar' => 'الصفوف من 10 إلى 12 مع تخصص ديني أو علمي'],
            ],

            // ===== Example: American Curriculum ==========
            [
                'education_system_id' => 3,
                'name' => ['en' => 'Elementary School', 'ar' => 'المدرسة الابتدائية'],
                'description' => ['en' => 'Grades 1-5', 'ar' => 'الصفوف من 1 إلى 5'],
            ],
            [
                'education_system_id' => 3,
                'name' => ['en' => 'Middle School', 'ar' => 'المدرسة المتوسطة'],
                'description' => ['en' => 'Grades 6-8', 'ar' => 'الصفوف من 6 إلى 8'],
            ],
            [
                'education_system_id' => 3,
                'name' => ['en' => 'High School', 'ar' => 'المدرسة الثانوية'],
                'description' => ['en' => 'Grades 9-12', 'ar' => 'الصفوف من 9 إلى 12'],
            ],

            // Add more systems similarly...
        ];

        foreach ($levels as $level) {
            EducationLevel::create($level); // create() handles HasTranslations
        }
    }
}
