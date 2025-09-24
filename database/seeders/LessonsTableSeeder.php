<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lessons = [
            [
                'lesson' => [
                    'title' => ['en' => 'Frontend Development', 'ar' => 'تطوير الواجهة الأمامية'],
                    'description' => ['en' => 'HTML, CSS, JavaScript and frontend frameworks', 'ar' => 'HTML و CSS و JavaScript وأطر عمل الواجهة الأمامية'],
                    'teacher_id' => 1,
                    'price' => 0.0,
                ],
                'contents' => [
                    [
                        'title' => ['en' => 'HTML Basics', 'ar' => 'أساسيات HTML'],
                        'description' => ['en' => 'Learn the structure of web pages using HTML.', 'ar' => 'تعلم هيكل صفحات الويب باستخدام HTML.'],
                        'lectures' => [
                            [
                                'title' => ['en' => 'HTML Introduction', 'ar' => 'مقدمة عن HTML'],
                                'description' => ['en' => 'Understanding the basics of HTML.', 'ar' => 'فهم أساسيات HTML.'],
                                'video' => '1077340382',
                            ],
                        ],
                    ],
                    [
                        'title' => ['en' => 'CSS Fundamentals', 'ar' => 'أساسيات CSS'],
                        'description' => ['en' => 'Style your web pages with CSS.', 'ar' => 'قم بتصميم صفحات الويب باستخدام CSS.'],
                        'lectures' => [
                            [
                                'title' => ['en' => 'CSS Selectors', 'ar' => 'المحددات في CSS'],
                                'description' => ['en' => 'Learn about different CSS selectors.', 'ar' => 'تعلم عن محددات CSS المختلفة.'],
                                'video' => '1077340382',
                            ],
                        ],
                    ],
                    [
                        'title' => ['en' => 'JavaScript Essentials', 'ar' => 'أساسيات JavaScript'],
                        'description' => ['en' => 'Make your web pages interactive with JavaScript.', 'ar' => 'اجعل صفحاتك التفاعلية باستخدام JavaScript.'],
                        'lectures' => [
                            [
                                'title' => ['en' => 'JavaScript Variables', 'ar' => 'المتغيرات في JavaScript'],
                                'description' => ['en' => 'Understanding variables in JavaScript.', 'ar' => 'فهم المتغيرات في JavaScript.'],
                                'video' => '1077340382',
                            ],
                        ],
                    ],
                    [
                        'title' => ['en' => 'Frontend Frameworks', 'ar' => 'أطر عمل الواجهة الأمامية'],
                        'description' => ['en' => 'Explore popular frontend frameworks like React and Vue.', 'ar' => 'استكشف أطر العمل الشهيرة للواجهة الأمامية مثل React و Vue.'],
                        'lectures' => [
                            [
                                'title' => ['en' => 'React Components', 'ar' => 'مكونات React'],
                                'description' => ['en' => 'Learn about components in React.', 'ar' => 'تعلم عن المكونات في React.'],
                                'video' => '1077340382',
                            ],
                        ],
                    ],
                ],
            ],

            // Add more lessons here in the same structure
            // Example: React.js, Vue.js, Backend, Mobile, Data Science
        ];

        foreach ($lessons as $item) {
            $lesson = Lesson::create($item['lesson']);

            foreach ($item['contents'] as $contentData) {
                $content = $lesson->contents()->create([
                    'title' => $contentData['title'],
                    'description' => $contentData['description'],
                ]);

                if (!empty($contentData['lectures'])) {
                    $content->lectures()->createMany($contentData['lectures']);
                }
            }
        }
    }
}
