<?php
// database/migrations/xxxx_xx_xx_create_students_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique(); // Nomor Induk Siswa
            $table->string('nisn')->unique()->nullable(); // NIS Nasional
            $table->string('name');
            $table->string('photo')->nullable();
            $table->string('class')->nullable(); // Kelas (X dkv 1)
            $table->string('major')->nullable(); // Jurusan
            $table->string('guardian_name')->nullable(); // Wali murid
            $table->string('guardian_phone')->nullable();
            $table->string('nickname')->nullable(); // Nama panggilan
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender'); // L/P
            $table->string('agama')->nullable();
            $table->integer('child_order')->nullable(); // Anak ke-
            $table->integer('siblings_count')->nullable();
            $table->text('address')->nullable();
            $table->string('live_with')->nullable(); // Orang tua kandung/tiri/yatim
            $table->string('distance_to_school')->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->string('blood_type')->nullable();
            $table->timestamps();
            
        });
    }
    public function down()
    {
        Schema::dropIfExists('students');
         $table->dropColumn('photo');
    }
    
};
