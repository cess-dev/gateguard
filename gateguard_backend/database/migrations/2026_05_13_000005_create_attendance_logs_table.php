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
    Schema::create('attendance_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
        $table->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();
        $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->enum('direction', ['entry', 'exit']);
        $table->enum('scan_source', ['qr', 'rfid', 'manual']);
        $table->enum('sync_status', ['synced', 'pending', 'conflict'])->default('synced');
        $table->string('client_uuid')->unique()->nullable();
        $table->string('verification_status')->default('authorized');
        $table->timestamp('scanned_at');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};
