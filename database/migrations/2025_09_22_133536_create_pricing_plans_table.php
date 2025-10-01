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
        Schema::create('pricing_plans', function (Blueprint $table) {
             $table->id();
        $table->string('name'); // Plan Name e.g. Starter, Pro
        $table->decimal('monthly_price', 8, 2);
        $table->decimal('yearly_price', 8, 2)->nullable();
        $table->text('features'); // JSON ya string comma-separated
        $table->boolean('is_active')->default(true);
        $table->integer('sort_order')->default(0);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_plans');
    }
};
