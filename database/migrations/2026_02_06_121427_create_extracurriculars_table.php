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
        Schema::create('extracurriculars', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained()->onDelete('cascade');
        $table->string('name');              // Nama kegiatan
        $table->string('position')->nullable(); // Ketua / Anggota
        $table->year('year');
        $table->string('achievement')->nullable();
        $table->timestamps();
    });


    }

    
};
