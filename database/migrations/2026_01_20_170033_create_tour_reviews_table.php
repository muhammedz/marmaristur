<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->tinyInteger('rating');
            $table->text('comment');
            $table->boolean('is_approved')->default(false);
            $table->string('locale', 5);
            $table->timestamps();

            $table->index(['tour_id', 'is_approved']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_reviews');
    }
};
