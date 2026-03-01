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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->decimal('fees', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->date('enrolment_start')->nullable();
            $table->date('enrolment_end')->nullable();
            $table->string('duration')->nullable();
            $table->json('level')->nullable();
            $table->json('tags')->nullable();
            $table->json('categories')->nullable();
            $table->integer('seats_limit')->nullable();
            $table->integer('seats_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletesTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
