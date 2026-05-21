<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('stock_code')->unique();
            $table->string('brand');
            $table->string('model');
            $table->year('year');
            $table->decimal('price', 15, 2);
            $table->integer('mileage');
            $table->string('color');
            $table->string('transmission');
            $table->string('fuel_type');
            $table->integer('engine_cc')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('condition');
            $table->string('vin')->nullable();
            $table->text('description')->nullable();
            $table->json('photos')->nullable();
            $table->string('status')->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
