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
        // إنشاء جدول wallets
        Schema::create('wallets', function (Blueprint $table) {

            $table->id(); // المفتاح الأساسي للجدول

            $table->unsignedBigInteger('user_id')->index(); 
            // ربط الـ wallet بالـ user، index لتحسين سرعة الاستعلامات

            $table->string('currency', 10); 
            // العملة الخاصة بالمحفظة (USD, BTC, USDT …)


            $table->decimal('balance', 18, 8)->default(0); 
            // رصيد المحفظة، 18 خانة ككل و8 أرقام عشرية

            $table->string('status')->default('active'); 
            // حالة المحفظة: active / disabled / frozen

            $table->timestamps(); 
            // created_at و updated_at تلقائياً

            // تعريف الـ foreign key للعلاقة مع جدول users
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade'); 
            // لو المستخدم اتحذف، كل محافظه تتحذف تلقائياً
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // حذف الجدول عند الرجوع عن الميجريشن
        Schema::dropIfExists('wallets');
    }
};
