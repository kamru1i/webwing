<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle');
            $table->string('short_description');
            $table->text('description');
            $table->json('features');
            $table->string('icon_path');
            $table->string('image_path');
            $table->string('portfolio_image_1');
            $table->string('portfolio_image_2');
            $table->string('accent_color_class')->default('color-1');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
