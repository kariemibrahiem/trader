<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            CountryTableSeeder::class,
            EducationSystemTableSeeder::class,
            EducationSystemLevelsTableSeeder::class,
            SubjectTableSeeder::class,
            TeachersTableSeeder::class,
            CategoriesTableSeeder::class,
            SubCategoriesTableSeeder::class,
            CoursesTableSeeder::class,
            LessonsTableSeeder::class,
            UsersTableSeeder::class,
            StudentSeeder::class,
            ChatSeeder::class,
            ParentSeeder::class
             

        ]);
     
        // Then create admin user
        Admin::create([
            "user_name" => "admin",
            "email" => "admin@admin.com",
            "password" => bcrypt("admin"),
            "code" => "admin",
            "image" => "testImage"
        ]);

        // Now assign the role (roles exist now)
        Admin::latest()->first()->assignRole("super_admin");
    }
}
