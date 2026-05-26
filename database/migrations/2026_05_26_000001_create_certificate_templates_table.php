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
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('layout')->default('classic');
            $table->string('font_family')->default('serif');
            $table->string('background_color', 7)->default('#F8F5EF');
            $table->string('border_color', 7)->default('#D4AF37');
            $table->string('accent_color', 7)->default('#D4AF37');
            $table->string('text_color', 7)->default('#1F2933');
            $table->json('design_defaults')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_templates');
    }
};
