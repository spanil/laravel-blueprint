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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('title', 400);
            $table->string('name', 400);
            $table->string('image', 200);
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('speciality', 400)->nullable();
            $table->string('degrees', 400)->nullable();
            $table->text('training')->nullable();
            $table->text('contact_info', 400)->nullable();
            $table->text('work_days', 400)->nullable();
            $table->json('services')->nullable();
            $table->json('qualification')->nullable();
            $table->boolean('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
