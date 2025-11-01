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
        Schema::create('lembaga_anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lembaga_id')
                ->constrained('lembaga')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            $table->string('nama_anggota');
            $table->string('jabatan');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lembaga_anggota');
    }
};
