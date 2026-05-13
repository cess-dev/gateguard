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
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
        $table->string('first_name');
        $table->string('last_name');
        $table->date('date_of_birth')->nullable();
        $table->string('photo_path')->nullable();
        $table->string('rfid_uid')->nullable()->unique();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
