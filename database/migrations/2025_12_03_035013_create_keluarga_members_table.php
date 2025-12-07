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
        Schema::create('keluarga_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_form_id')->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->string('nik')->nullable();
            $table->integer('umur')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->integer('penghasilan')->nullable();
            $table->string('foto_ktp')->nullable();
            $table->enum('hubungan', ['ayah', 'ibu', 'anak', 'lainnya'])->default('lainnya');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluarga_members');
    }
};
