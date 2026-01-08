<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            
            // Multilingual fields
            $table->text('description_en')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('ingrediant_en')->nullable();
            $table->text('ingrediant_fr')->nullable();
            $table->text('use_en')->nullable();
            $table->text('use_fr')->nullable();
            
            // Images - stored directly in storage/app/public
            $table->string('image')->nullable();
            $table->json('images')->nullable();
            
            // Foreign keys
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tag_id')->nullable()->constrained()->nullOnDelete();
            
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
