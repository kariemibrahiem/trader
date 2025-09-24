<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => ['en' => 'Web Development', 'ar' => 'تطوير الويب'],
                'description' => [
                    'en' => 'Learn to build modern websites and web applications using the latest technologies.',
                    'ar' => 'تعلم كيفية بناء مواقع وتطبيقات ويب حديثة باستخدام أحدث التقنيات.'
                ]
            ],
            [
                'name' => ['en' => 'Mobile Development', 'ar' => 'تطوير تطبيقات الهاتف'],
                'description' => [
                    'en' => 'Master mobile app development for iOS and Android platforms.',
                    'ar' => 'إتقان تطوير تطبيقات الهواتف لمنصات iOS و Android.'
                ]
            ],
            [
                'name' => ['en' => 'Data Science', 'ar' => 'علوم البيانات'],
                'description' => [
                    'en' => 'Explore data analysis, machine learning, and artificial intelligence techniques.',
                    'ar' => 'استكشاف تحليل البيانات، التعلم الآلي، وتقنيات الذكاء الاصطناعي.'
                ]
            ],
            [
                'name' => ['en' => 'Programming Languages', 'ar' => 'لغات البرمجة'],
                'description' => [
                    'en' => 'Learn various programming languages from beginner to advanced levels.',
                    'ar' => 'تعلم لغات البرمجة المختلفة من المستوى المبتدئ إلى المتقدم.'
                ]
            ],
            [
                'name' => ['en' => 'Game Development', 'ar' => 'تطوير الألعاب'],
                'description' => [
                    'en' => 'Create interactive games using popular engines and frameworks.',
                    'ar' => 'إنشاء ألعاب تفاعلية باستخدام المحركات والأطر الشهيرة.'
                ]
            ],
            [
                'name' => ['en' => 'DevOps & Cloud Computing', 'ar' => 'ديف أوبس والحوسبة السحابية'],
                'description' => [
                    'en' => 'Learn about deployment, automation, and cloud services management.',
                    'ar' => 'تعلم عن النشر، الأتمتة، وإدارة خدمات الحوسبة السحابية.'
                ]
            ],
            [
                'name' => ['en' => 'Cybersecurity', 'ar' => 'الأمن السيبراني'],
                'description' => [
                    'en' => 'Protect systems and networks from digital attacks and vulnerabilities.',
                    'ar' => 'حماية الأنظمة والشبكات من الهجمات الرقمية والثغرات.'
                ]
            ],
            [
                'name' => ['en' => 'Database Design & Development', 'ar' => 'تصميم وتطوير قواعد البيانات'],
                'description' => [
                    'en' => 'Master database management systems and query languages.',
                    'ar' => 'إتقان أنظمة إدارة قواعد البيانات ولغات الاستعلام.'
                ]
            ],
            [
                'name' => ['en' => 'Software Testing', 'ar' => 'اختبار البرمجيات'],
                'description' => [
                    'en' => 'Learn various software testing methodologies and tools.',
                    'ar' => 'تعلم مختلف منهجيات وأدوات اختبار البرمجيات.'
                ]
            ],
            [
                'name' => ['en' => 'UI/UX Design', 'ar' => 'تصميم واجهة وتجربة المستخدم'],
                'description' => [
                    'en' => 'Create beautiful and user-friendly interfaces and experiences.',
                    'ar' => 'إنشاء واجهات وتجارب مستخدم جميلة وسهلة الاستخدام.'
                ]
            ],
            [
                'name' => ['en' => 'IT Certifications', 'ar' => 'شهادات تقنية المعلومات'],
                'description' => [
                    'en' => 'Prepare for various IT certification exams and boost your career.',
                    'ar' => 'التحضير لمختلف اختبارات شهادات تقنية المعلومات وتعزيز مسارك المهني.'
                ]
            ],
            [
                'name' => ['en' => 'Network & Security', 'ar' => 'الشبكات والأمن'],
                'description' => [
                    'en' => 'Understand network infrastructure and security protocols.',
                    'ar' => 'فهم بنية الشبكات وبروتوكولات الأمان.'
                ]
            ],
            [
                'name' => ['en' => 'Artificial Intelligence', 'ar' => 'الذكاء الاصطناعي'],
                'description' => [
                    'en' => 'Dive into machine learning, neural networks, and AI applications.',
                    'ar' => 'الغوص في التعلم الآلي، الشبكات العصبية، وتطبيقات الذكاء الاصطناعي.'
                ]
            ],
            [
                'name' => ['en' => 'Blockchain', 'ar' => 'البلوك تشين'],
                'description' => [
                    'en' => 'Learn about cryptocurrency, smart contracts, and decentralized applications.',
                    'ar' => 'تعلم عن العملات الرقمية، العقود الذكية، والتطبيقات اللامركزية.'
                ]
            ],
            [
                'name' => ['en' => 'Business & Productivity', 'ar' => 'الأعمال والإنتاجية'],
                'description' => [
                    'en' => 'Tools and techniques to improve business operations and personal productivity.',
                    'ar' => 'أدوات وتقنيات لتحسين العمليات التجارية والإنتاجية الشخصية.'
                ]
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
