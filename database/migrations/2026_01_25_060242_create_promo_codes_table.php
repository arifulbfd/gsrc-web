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
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade');
            $table->integer('discount')->default(0);
            $table->enum('type', ['percent', 'fixed'])->default('percent');
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(false);
            $table->integer('limit')->default(0);
            $table->integer('limit_count')->default(0);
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
        Schema::dropIfExists('promo_codes');
    }
};
