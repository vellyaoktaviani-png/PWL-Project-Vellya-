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
        Schema::create('table__mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->string('Jurusan_id');
            $table->string('Kode Mk');
            $table->string('Nama Mk');
            $table->string('sks');
            $table->string('Dosen_id');
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table__mata_kuliah');
    }
};
