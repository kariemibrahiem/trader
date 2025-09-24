<?php

namespace Database\Seeders;

use App\Models\SubCategory;
use Illuminate\Database\Seeder;

class SubCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subCategories = [
            // Web Development
            [
                'name' => ['en' => 'Frontend Development', 'ar' => 'تطوير الواجهة الأمامية'],
                'description' => ['en' => 'HTML, CSS, JavaScript and frontend frameworks', 'ar' => 'HTML و CSS و JavaScript وأطر العمل للواجهة الأمامية'],
                'category_id' => 1,
            ],
            [
                'name' => ['en' => 'Backend Development', 'ar' => 'تطوير الواجهة الخلفية'],
                'description' => ['en' => 'Server-side programming and database integration', 'ar' => 'برمجة الخادم ودمج قواعد البيانات'],
                'category_id' => 1,
            ],
            [
                'name' => ['en' => 'Full Stack Development', 'ar' => 'تطوير Full Stack'],
                'description' => ['en' => 'Complete web development from front to back', 'ar' => 'تطوير الويب الكامل من الواجهة الأمامية إلى الخلفية'],
                'category_id' => 1,
            ],

            // Mobile Development
            [
                'name' => ['en' => 'Android Development', 'ar' => 'تطوير أندرويد'],
                'description' => ['en' => 'Building apps for Android devices', 'ar' => 'بناء تطبيقات لأجهزة أندرويد'],
                'category_id' => 2,
            ],
            [
                'name' => ['en' => 'iOS Development', 'ar' => 'تطوير iOS'],
                'description' => ['en' => 'Building apps for Apple devices', 'ar' => 'بناء تطبيقات لأجهزة Apple'],
                'category_id' => 2,
            ],

            // Data Science
            [
                'name' => ['en' => 'Machine Learning', 'ar' => 'تعلم الآلة'],
                'description' => ['en' => 'Algorithms that improve through experience', 'ar' => 'خوارزميات تتحسن مع التجربة'],
                'category_id' => 3,
            ],
            [
                'name' => ['en' => 'Data Visualization', 'ar' => 'تصوير البيانات'],
                'description' => ['en' => 'Graphical representation of data', 'ar' => 'تمثيل بياني للبيانات'],
                'category_id' => 3,
            ],

            // Programming Languages
            [
                'name' => ['en' => 'Python', 'ar' => 'بايثون'],
                'description' => ['en' => 'Versatile and beginner-friendly language', 'ar' => 'لغة متعددة الاستخدام وسهلة للمبتدئين'],
                'category_id' => 4,
            ],
            [
                'name' => ['en' => 'JavaScript', 'ar' => 'جافاسكربت'],
                'description' => ['en' => 'The language of the web', 'ar' => 'لغة الويب الأساسية'],
                'category_id' => 4,
            ],

            // DevOps & Cloud
            [
                'name' => ['en' => 'Docker', 'ar' => 'دوكر'],
                'description' => ['en' => 'Containerization platform', 'ar' => 'منصة الحاويات'],
                'category_id' => 5,
            ],
            [
                'name' => ['en' => 'AWS', 'ar' => 'أمازون ويب سيرفيسز'],
                'description' => ['en' => 'Amazon Web Services cloud platform', 'ar' => 'منصة الحوسبة السحابية من أمازون'],
                'category_id' => 5,
            ],

            // Add more subcategories here
        ];

        foreach ($subCategories as $subCategory) {
            SubCategory::create($subCategory);
        }
    }
}
