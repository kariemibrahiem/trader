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
        // إنشاء جدول trading_accounts
        Schema::create('trading_accounts', function (Blueprint $table) {

            $table->id(); // المفتاح الأساسي للجدول

            $table->unsignedBigInteger('user_id')->index(); 
            // العمود اللي بيربط الـ trading account بالـ user
            // index لتحسين سرعة الاستعلامات

            $table->string('api_key'); 
            // مفتاح API اللي المستخدم بياخده من منصة التداول

            $table->string('api_secret'); 
            // سر الـ API، مهم جداً ومفروض يتحفظ بشكل آمن

            $table->string('account_type')->default('demo'); 
            // نوع الحساب: 'demo' أو 'live'، افتراضي demo

            $table->decimal('balance', 18, 8)->default(0); 
            // رصيد الحساب، 18 خانة ككل و8 أرقام عشرية
            
            $table->string('account_name'); 


            $table->boolean('status')->default(0); 
            // حالة الحساب: active / disabled / suspended

            $table->timestamp('last_sync')->nullable(); 
            // آخر مرة تم فيها تحديث بيانات الحساب من الـ API

            $table->timestamps(); 
            // created_at و updated_at تلقائياً

            // تعريف الـ foreign key للعلاقة مع جدول users
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade'); 
            // لو المستخدم اتحذف، كل حساباته تتحذف تلقائياً
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // حذف الجدول عند الرجوع عن الميجريشن
        Schema::dropIfExists('trading_accounts');
    }
};
