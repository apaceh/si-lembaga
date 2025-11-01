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
        Schema::create('lembaga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kabupaten_id')
                ->constrained('kabupaten')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            $table->string('nama_lembaga');
            $table->date('tgl_sk_dikeluarkan');
            $table->string('penerbit_surat_pengesahan');
            $table->string('no_hp');
            $table->string('alamat');
            $table->tinyInteger('status');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lembaga');
    }
};
