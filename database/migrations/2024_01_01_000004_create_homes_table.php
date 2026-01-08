<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homes', function (Blueprint $table) {
            $table->id();
            
            // Hero Section
            $table->string('h_title_en')->nullable();
            $table->string('h_title_fr')->nullable();
            $table->text('h_description_en')->nullable();
            $table->text('h_description_fr')->nullable();
            
            // About Section
            $table->text('About_en')->nullable();
            $table->text('About_fr')->nullable();
            
            // Vision Section
            $table->text('Vision_en')->nullable();
            $table->text('Vision_fr')->nullable();
            
            // Mission Section
            $table->text('Mission_en')->nullable();
            $table->text('Mission_fr')->nullable();
            
            // Values Section
            $table->text('Values_en')->nullable();
            $table->text('Values_fr')->nullable();
            
            // History Section
            $table->text('history_en')->nullable();
            $table->text('history_fr')->nullable();
            
            // Images - stored directly in storage
            $table->string('hero_image')->nullable();
            $table->string('about_image')->nullable();
            $table->string('Vision_image')->nullable();
            $table->string('Mission_image')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homes');
    }
};
