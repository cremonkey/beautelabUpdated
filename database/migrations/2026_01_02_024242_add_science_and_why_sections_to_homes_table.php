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
        Schema::table('homes', function (Blueprint $table) {
            // Why BeautéLab Section
            $table->string('why_title_en')->nullable();
            $table->string('why_title_fr')->nullable();
            $table->text('why_description_en')->nullable();
            $table->text('why_description_fr')->nullable();
            $table->json('why_cards')->nullable(); // Stores array of {icon, title_en, title_fr, desc_en, desc_fr}

            // Scientific Excellence (Research) Section
            $table->string('sci_title_en')->nullable();
            $table->string('sci_title_fr')->nullable();
            $table->text('sci_description_en')->nullable();
            $table->text('sci_description_fr')->nullable();
            $table->string('sci_image')->nullable();
            $table->json('sci_features')->nullable(); // Stores array of {title_en, title_fr, desc_en, desc_fr}
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homes', function (Blueprint $table) {
            $table->dropColumn([
                'why_title_en', 'why_title_fr',
                'why_description_en', 'why_description_fr',
                'why_cards',
                'sci_title_en', 'sci_title_fr',
                'sci_description_en', 'sci_description_fr',
                'sci_image',
                'sci_features'
            ]);
        });
    }
};
