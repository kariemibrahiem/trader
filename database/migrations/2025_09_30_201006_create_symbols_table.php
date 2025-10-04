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
        Schema::create('symbols', function (Blueprint $table) {
            $table->id();

            // الأساسيات
            $table->string('name')->unique();        // الرمز الكامل (BNTETH)
            $table->string('BinanceStatus')->default('TRADING'); // حالة التداول TRADING, BREAK ..
            $table->string('baseAsset');               // العملة الأساسية (BNT)
            $table->integer('baseAssetPrecision');     // الدقة للأصل
            $table->string('quoteAsset');              // العملة المقابلة (ETH)
            $table->integer('quotePrecision');         // الدقة للـ quote
            $table->integer('quoteAssetPrecision');    // دقة إضافية للـ quote
            $table->integer('baseCommissionPrecision')->nullable(); // دقة العمولة للأصل
            $table->integer('quoteCommissionPrecision')->nullable(); // دقة العمولة للـ quote

            // أنواع الأوامر المسموحة
            $table->json('orderTypes')->nullable();    

            // Flags (boolean options)
            $table->boolean('icebergAllowed')->default(false);
            $table->boolean('ocoAllowed')->default(false);
            $table->boolean('otoAllowed')->default(false);
            $table->boolean('quoteOrderQtyMarketAllowed')->default(false);
            $table->boolean('allowTrailingStop')->default(false);
            $table->boolean('cancelReplaceAllowed')->default(false);
            $table->boolean('amendAllowed')->default(false);
            $table->boolean('pegInstructionsAllowed')->default(false);
            $table->boolean('isSpotTradingAllowed')->default(false);
            $table->boolean('isMarginTradingAllowed')->default(false);

            // القوانين والقيود (filters) هتتخزن كـ JSON
            $table->json('filters')->nullable();

            // لو حبيت تضيف control من عندك
            $table->boolean('active')->default(true); 

            $table->boolean('status')->default(1); // حالة التفعيل

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('symbols');
    }
};
