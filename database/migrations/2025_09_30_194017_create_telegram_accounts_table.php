<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // إنشاء جدول telegram_accounts
        Schema::create('telegram_accounts', function (Blueprint $table) {

            $table->id(); // المفتاح الأساسي للجدول

            $table->unsignedBigInteger('user_id')->index(); 
            // ربط حساب التلجرام بالـ user
            // index لتحسين سرعة الاستعلامات

            $table->string('chat_id'); 
            // معرف المستخدم في تلجرام، مهم للإرسال

            $table->string('username')->nullable(); 
            // اسم المستخدم على تلجرام، اختياري

            $table->string('status')->default('active'); 
            // حالة الحساب: active / blocked

            $table->timestamps(); 
            // created_at و updated_at تلقائياً

            // تعريف الـ foreign key للعلاقة مع جدول users
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade'); 
            // لو المستخدم اتحذف، الحساب يتحذف تلقائياً
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // حذف الجدول عند الرجوع عن الميجريشن
        Schema::dropIfExists('telegram_accounts');
    }
};
