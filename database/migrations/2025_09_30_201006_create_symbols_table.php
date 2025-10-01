<?php

use App\Enums\SymbolsEnum;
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
        // إنشاء جدول symbols لتخزين العملات أو الأدوات المالية
        Schema::create('symbols', function (Blueprint $table) {

            $table->id(); 
            // المفتاح الأساسي للجدول

            $table->string('name'); 
            // اسم العملة/الأداة المالية (مثال: Bitcoin)

            $table->string('code'); 
            // الكود الخاص بالعملة/الأداة (مثال: BTC)

            // نوع العملة/الأداة: crypto, fiat, stock ... حسب Enum
            $table->enum('type', array_map(fn($case) => $case->value, SymbolsEnum::cases()));

            $table->boolean('status')->default(true); 
            // حالة العملة/الأداة: active / inactive

            $table->timestamps(); 
            // created_at و updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // حذف الجدول عند الرجوع عن الميجريشن
        Schema::dropIfExists('symbols');
    }
};
