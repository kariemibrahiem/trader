<?php

namespace Database\Seeders;

use App\Models\Family;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ParentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Family::create([
            'name' => 'Test Family',
            'email' => 'family@example.com',
            'password' => Hash::make('password123'), // لازم يتعمله hash
            'phone' => '01012345678',
            'gender' => 'male', // لازم يكون قيمة موجودة في GenderTypesEnums
            'education_level_id' => 1, // يفترض عندك بيانات في جدول education_levels
            'description' => 'This is a test family description',
            'profile_image' => null,
            'email_verified_at' => now(),
        ]);

    }
}
