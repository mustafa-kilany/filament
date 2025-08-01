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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('thumbnail')->nullable();      // image path or URL
            $table->string('title');
            $table->string('color')->nullable();          // hex code or name
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // assumes categories table exists
            $table->text('content');
            $table->json('tags')->nullable();             // or use string if storing comma-separated
            $table->boolean('published')->default(false); // or use timestamp if needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
