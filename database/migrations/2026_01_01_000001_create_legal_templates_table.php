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
        Schema::create('legal_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('subject');
            $table->longText('body');
            $table->string('header_image_path')->nullable();
            $table->string('footer_type')->default('text'); // text, image
            $table->text('footer_text')->nullable();
            $table->string('footer_image_path')->nullable();
            $table->string('signature_image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_hindi')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_templates');
    }
};
