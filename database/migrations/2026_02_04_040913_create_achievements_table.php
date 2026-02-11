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
        Schema::create('achievements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained()->onDelete('cascade');
        $table->string('title'); // Nama prestasi
        $table->string('category'); // Akademik, Olahraga, Seni
        $table->string('level'); // Sekolah, Kabupaten, Provinsi, Nasional, Internasional
        $table->string('rank'); // Juara 1, 2, 3, Harapan
        $table->year('year');
        $table->string('certificate')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
