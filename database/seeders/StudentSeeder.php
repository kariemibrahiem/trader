<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    public function run()
    {
        // عدد الطلاب المراد إنشاؤهم
        $totalStudents = 10;

        for ($i = 1; $i <= $totalStudents; $i++) {
            Student::create([
                'name' => "Student $i",
                'email' => "student$i@example.com",
                'password' => bcrypt('password123'), 
                'phone' => '010' . rand(10000000, 99999999),
                'status' => 1,
                'email_verified_at' => Carbon::now(),
                'description' => "This is the description for Student $i",
                'education_level_id' => rand(1, 3), 
                'address' => "Address $i",
                'gender' => "male", 
                'profile_image' => null, 
            ]);
        }

        $this->command->info("$totalStudents students created successfully!");
    }
}
