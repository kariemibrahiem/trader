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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string("logo")->nullable();
            $table->string("favicon")->nullable();
            $table->string("site_name")->nullable();
            $table->integer("vat_value");
            $table->string("phone")->nullable();
            $table->string("email")->nullable();
            // $table->integer("max_capital")->nullable();
            // $table->integer("min_capital")->nullable();
            // $table->integer("min_grid")->nullable();
            // $table->integer("max_grid")->nullable();
            // $table->integer("min_sprade")->nullable();
            // $table->integer("max_sprade")->nullable();
            $table->string("bot_api")->nullable();
            $table->string("lat")->nullable();
            $table->string("long")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
