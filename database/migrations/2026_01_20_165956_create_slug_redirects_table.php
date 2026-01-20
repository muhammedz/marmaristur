<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('old_slug');
            $table->string('new_slug');
            $table->string('locale', 5);
            $table->string('sluggable_type');
            $table->unsignedBigInteger('sluggable_id');
            $table->integer('redirect_type')->default(301);
            $table->timestamps();

            $table->index(['locale', 'old_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slug_redirects');
    }
};
