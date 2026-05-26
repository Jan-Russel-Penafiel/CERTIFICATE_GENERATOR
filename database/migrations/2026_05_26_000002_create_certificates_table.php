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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('certificate_template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('certificate_number')->unique();
            $table->string('recipient_name');
            $table->string('event_title');
            $table->date('issued_on');
            $table->text('description')->nullable();
            $table->string('layout')->default('classic');
            $table->string('font_family')->default('serif');
            $table->string('background_color', 7)->default('#F8F5EF');
            $table->string('border_color', 7)->default('#D4AF37');
            $table->string('accent_color', 7)->default('#D4AF37');
            $table->string('text_color', 7)->default('#1F2933');
            $table->string('logo_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('background_path')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'issued_on']);
            $table->index(['certificate_template_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
