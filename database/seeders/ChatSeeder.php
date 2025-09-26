<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Musonza\Chat\ConfigurationManager;

class ChatSeeder extends Seeder
{
    public function run()
    {
        // إنشاء 5 طلاب تجريبيين
        $students = [];
        for ($i = 1; $i <= 5; $i++) {
            $students[] = Student::create([
                'name' => "Student $i",
                'email' => "student$i@example.com",
                'password' => bcrypt('password'),
                'phone' => '010' . rand(10000000, 99999999),
                'status' => 1,
                'email_verified_at' => Carbon::now(),
                'description' => "Description for student $i",
                'education_level_id' => 1,
                'address' => "Address $i",
                'gender' => "male",
                'profile_image' => null,
            ]);
        }

        // إنشاء محادثات بين الطلاب
        for ($i = 0; $i < count($students)-1; $i++) {
            $conversationId = (string) Str::uuid();

            DB::table(ConfigurationManager::CONVERSATIONS_TABLE)->insert([
                'id' => $conversationId,
                'private' => true,
                'direct_message' => true,
                'data' => json_encode(['topic' => "Conversation between students"]),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            // مشاركة الطالبين
            foreach ([$students[$i], $students[$i+1]] as $student) {
                $participationId = DB::table(ConfigurationManager::PARTICIPATION_TABLE)->insertGetId([
                    'messageable_id' => $student->id,
                    'messageable_type' => Student::class,
                    'conversation_id' => $conversationId,
                    'settings' => json_encode(['notifications' => true]),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // إنشاء رسالة لكل مشارك
                $messageId = DB::table(ConfigurationManager::MESSAGES_TABLE)->insertGetId([
                    'body' => "Hello from {$student->name}",
                    'participation_id' => $participationId,
                    'conversation_id' => $conversationId,
                    'type' => 'text',
                    'data' => null,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // إنشاء إشعار للرسالة
                DB::table(ConfigurationManager::MESSAGE_NOTIFICATIONS_TABLE)->insert([
                    'message_id' => $messageId,
                    'messageable_id' => $student->id,
                    'messageable_type' => Student::class,
                    'participation_id' => $participationId,
                    'is_seen' => false,
                    'is_sender' => true,
                    'flagged' => false,
                    'conversation_id' => $conversationId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }

        $this->command->info("Students and chat seeded successfully!");
    }
}
