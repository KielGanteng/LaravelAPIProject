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
        Schema::create('events', function (Blueprint $table) {
            $table->id(); // Primary key standar (id)
            $table->string('title');
            $table->text('description');
            $table->date('date');
            $table->unsignedBigInteger('id_perusahaan')->nullable();
            $table->unsignedBigInteger('id_tugas')->nullable();
            $table->string('user_identifier'); // Untuk mengaitkan dengan user
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('id_perusahaan')->references('id_perusahaan')->on('companies')->onDelete('set null');
            $table->foreign('id_tugas')->references('id_tugas')->on('tasks')->onDelete('set null');
            
            // Index untuk performa query
            $table->index('user_identifier');
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};