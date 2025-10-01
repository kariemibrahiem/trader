<?php

use App\Enums\WalletTransactionEnums;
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
        // إنشاء جدول wallet_logs لتسجيل كل المعاملات على المحافظ
        Schema::create('wallet_logs', function (Blueprint $table) {

            $table->id(); // المفتاح الأساسي

            // العلاقة مع جدول wallets
            $table->foreignId('wallet_id')
                  ->constrained('wallets')
                  ->cascadeOnDelete(); // لو المحفظة اتحدفت، يتم حذف الـ log تلقائياً

            $table->decimal('amount', 18, 8); 
            // مبلغ المعاملة، decimal ليدعم العملات الرقمية
            
            $table->string('currency', 10); 
            // العملة الخاصة بالمحفظة (USD, BTC, USDT …)

            // نوع المعاملة: withdraw / deposit باستخدام ENUM
            $table->enum('type', array_map(fn($case) => $case->value, WalletTransactionEnums::cases()));

            // العلاقة مع جدول users
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete(); // لو المستخدم اتحذف، الـ log يتحذف تلقائياً

            $table->timestamps(); // created_at و updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_logs');
    }
};
