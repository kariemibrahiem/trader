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
                  ->cascadeOnDelete();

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

            // السعر
            $table->decimal('price', 18, 8);

            // الكمية
            $table->decimal('quantity', 18, 8);

            // الكمية
            $table->decimal('profit', 18, 8);

            // الحالة: pending / completed / canceled / failed
            $table->enum('status', ['pending', 'completed', 'canceled', 'failed'])->default('pending');

            // وقت التنفيذ (ممكن يكون null لحد ما الأوردر يتنفذ)
            $table->timestamp('executed_at')->nullable();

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
