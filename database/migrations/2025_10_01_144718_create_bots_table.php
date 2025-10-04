<?php

use App\Enums\StrategyEnum;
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
        Schema::create('bots', function (Blueprint $table) {
            $table->id();

            // المستخدم اللي يملك البوت
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();


            // رأس المال اللي يشتغل بيه البوت
            $table->decimal('capital', 18, 8);

            // العملة/الأداة اللي بيتداول عليها
            $table->foreignId('symbol_id')
                  ->constrained('symbols')
                  ->cascadeOnDelete();

            // سعر البداية
            $table->decimal('start_price', 18, 8);

            // عدد مستويات الجريد
            $table->integer('buy_grid_levels');
            $table->integer('sell_grid_levels');

            // السبريد (فرق السعر)
            $table->decimal('spread', 18, 8);

            $table->decimal("order_size" , 18 , 8);
            // calc auto 


            // حالة البوت (شغال/متوقف)
            $table->boolean('status')->default(true);

            

            // الاستراتيجية
            $table->enum('strategy', array_map(fn($case) => $case->value, StrategyEnum::cases()));

            // الحساب اللي هيشتغل عليه
            $table->foreignId('trading_account_id')
                  ->constrained('trading_accounts')
                  ->cascadeOnDelete();

            // الكمية
            $table->decimal('profit', 18, 8);

            

            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bots');
    }
};
