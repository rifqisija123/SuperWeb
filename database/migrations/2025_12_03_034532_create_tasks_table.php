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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('relawan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('koordinator_id')->constrained()->cascadeOnDelete();
            $table->text('catatan_tugas')->nullable();
            $table->text('wilayah_kunjungan')->nullable();
            $table->integer('target_kunjungan')->default(0);
            $table->date('deadline')->nullable();
            $table->enum('status', [
                'diberikan', 'sedang', 'selesai', 'menunggu_verifikasi'
            ])->default('diberikan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
