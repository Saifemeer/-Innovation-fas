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
        Schema::create('portfolio_items', function (Blueprint $table) {
          
            $table->id();
            $table->foreignId('category_id')->constrained('portfolio_categories')->onDelete('cascade'); 
            $table->string('title');            // Project title
            $table->string('slug')->unique();   // SEO friendly slug
            $table->string('image');            // Portfolio thumbnail
            $table->text('description')->nullable(); // Project short description
            $table->string('project_url')->nullable(); // Optional project link
            $table->timestamps();
         });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};
