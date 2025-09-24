<?php

namespace Database\Seeders;

use App\Enums\CourseLevelsEnums;
use App\Models\Course;
use Illuminate\Database\Seeder;

class CoursesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'title' => ['en' => 'Frontend Development', 'ar' => 'تطوير الواجهة الأمامية'],
                'description' => ['en' => 'HTML, CSS, JavaScript and frontend frameworks', 'ar' => 'تعلم HTML و CSS و JavaScript وأطر العمل الخاصة بالواجهة الأمامية'],
                'sub_category_id' => 1,
                'teacher_id' => 1,
                'level' => CourseLevelsEnums::BEGINNER,
                'contents' => [
                    [
                        'title' => ['en' => 'HTML Basics', 'ar' => 'أساسيات HTML'],
                        'description' => ['en' => 'Learn the structure of web pages using HTML.', 'ar' => 'تعلم هيكل صفحات الويب باستخدام HTML.'],
                        'lectures' => [
                            ['title' => ['en' => 'HTML Introduction', 'ar' => 'مقدمة HTML'], 'description' => ['en' => 'Understanding the basics of HTML.', 'ar' => 'فهم أساسيات HTML.'], 'video' => '1077340382'],
                            ['title' => ['en' => 'HTML Elements', 'ar' => 'عناصر HTML'], 'description' => ['en' => 'Learn about HTML elements and tags.', 'ar' => 'تعلم عن عناصر HTML والعلامات.'], 'video' => '1077340382'],
                        ],
                    ],
                    [
                        'title' => ['en' => 'CSS Fundamentals', 'ar' => 'أساسيات CSS'],
                        'description' => ['en' => 'Style your web pages with CSS.', 'ar' => 'قم بتنسيق صفحات الويب الخاصة بك باستخدام CSS.'],
                        'lectures' => [
                            ['title' => ['en' => 'CSS Selectors', 'ar' => 'محددات CSS'], 'description' => ['en' => 'Learn about different CSS selectors.', 'ar' => 'تعلم عن محددات CSS المختلفة.'], 'video' => '1077340382'],
                        ],
                    ],
                    [
                        'title' => ['en' => 'JavaScript Essentials', 'ar' => 'أساسيات JavaScript'],
                        'description' => ['en' => 'Make your web pages interactive with JavaScript.', 'ar' => 'اجعل صفحات الويب الخاصة بك تفاعلية باستخدام JavaScript.'],
                        'lectures' => [
                            ['title' => ['en' => 'JavaScript Variables', 'ar' => 'متغيرات JavaScript'], 'description' => ['en' => 'Understanding variables in JavaScript.', 'ar' => 'فهم المتغيرات في JavaScript.'], 'video' => '1077340382'],
                        ],
                    ],
                    [
                        'title' => ['en' => 'Frontend Frameworks', 'ar' => 'أطر العمل للواجهة الأمامية'],
                        'description' => ['en' => 'Explore popular frontend frameworks like React and Vue.', 'ar' => 'استكشف أطر العمل الشهيرة للواجهة الأمامية مثل React و Vue.'],
                        'lectures' => [
                            ['title' => ['en' => 'React Components', 'ar' => 'مكونات React'], 'description' => ['en' => 'Learn about components in React.', 'ar' => 'تعلم عن المكونات في React.'], 'video' => '1077340382'],
                        ],
                    ],
                ],
            ],

            [
                'title' => ['en' => 'React.js', 'ar' => 'ريأكت.js'],
                'description' => ['en' => 'Frontend framework', 'ar' => 'إطار عمل للواجهة الأمامية'],
                'sub_category_id' => 1,
                'teacher_id' => 1,
                'level' => CourseLevelsEnums::BEGINNER,
                'contents' => [
                    [
                        'title' => ['en' => 'JavaScript Essentials', 'ar' => 'أساسيات JavaScript'],
                        'description' => ['en' => 'Make your web pages interactive with JavaScript.', 'ar' => 'اجعل صفحات الويب الخاصة بك تفاعلية باستخدام JavaScript.'],
                        'lectures' => [
                            ['title' => ['en' => 'JS Variables', 'ar' => 'متغيرات JS'], 'description' => ['en' => 'Variables in JS.', 'ar' => 'المتغيرات في JS.'], 'video' => '1077340382'],
                        ],
                    ],
                    [
                        'title' => ['en' => 'React Framework', 'ar' => 'إطار عمل React'],
                        'description' => ['en' => 'Explore React.', 'ar' => 'استكشف React.'],
                        'lectures' => [
                            ['title' => ['en' => 'React Components', 'ar' => 'مكونات React'], 'description' => ['en' => 'Learn React components.', 'ar' => 'تعلم مكونات React.'], 'video' => '1077340382'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            $contentsData = $courseData['contents'] ?? [];
            unset($courseData['contents']);

            $course = Course::create($courseData);

            foreach ($contentsData as $contentData) {
                $lecturesData = $contentData['lectures'] ?? [];
                unset($contentData['lectures']);

                $content = $course->contents()->create($contentData);

                foreach ($lecturesData as $lectureData) {
                    $content->lectures()->create($lectureData);
                }
            }
        }
    }
}
