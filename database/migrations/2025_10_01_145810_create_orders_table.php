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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // المستخدم صاحب الأوردر
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // البوت اللي نفذ الأوردر (اختياري)
            $table->foreignId('bot_id')
                  ->nullable()
                  ->constrained('bots')
                  ->nullOnDelete();

            // حساب التداول المستخدم
            $table->foreignId('trading_account_id')
                  ->constrained('trading_accounts')
                  ->cascadeOnDelete();

            // العملة/الأداة
            $table->foreignId('symbol_id')
                  ->constrained('symbols')
                  ->cascadeOnDelete();

            // نوع الأوردر: buy / sell
            $table->enum('type', ['buy', 'sell']);

            // السعر المطلوب
            $table->decimal('price', 18, 8);

            // الكمية المطلوبة
            $table->decimal('quantity', 18, 8);

            // الربح المحقق (افتراضي صفر)
            $table->decimal('profit', 18, 8)->default(0);

            // حالة الأوردر
            $table->enum('status', ['pending','filled','cancelled','failed'])
                  ->default('pending');

            // بيانات التنفيذ (وقت التنفيذ + السعر والكميات بعد التنفيذ)
            $table->decimal('filled_price', 18, 8)->nullable();
            $table->decimal('filled_quantity', 18, 8)->nullable();
            $table->timestamp('filled_at')->nullable();

            // وقت التنفيذ (ممكن يكون null لحد ما الأوردر يتنفذ)
            $table->timestamp('executed_at')->nullable();

            // فهارس عشان البحث السريع
            $table->index(['symbol_id','status','price'], 'orders_symbol_status_price_idx');
            $table->index(['bot_id','status'], 'orders_bot_status_idx');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
