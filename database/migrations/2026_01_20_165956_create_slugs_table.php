<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slugs', function (Blueprint $table) {
            $table->id();
            $table->string('sluggable_type');
            $table->unsignedBigInteger('sluggable_id');
            $table->string('locale', 5);
            $table->string('slug');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['locale', 'slug']);
            $table->index(['sluggable_type', 'sluggable_id']);
            $table->index(['locale', 'slug', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slugs');
    }
};
