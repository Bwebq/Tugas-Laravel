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
        Schema::create('tbl_pinjam', function (Blueprint $table) {
            $table->increments('id_pinjam');
            $table->unsignedInteger('id_siswa');
            $table->foreign("id_siswa")
                  ->references("id_siswa")
                  ->on("tbl_siswa")
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();
            $table->unsignedInteger('id_petugas');
            $table->foreign("id_petugas")
                  ->references("id_petugas")
                  ->on("tbl_petugas")
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjam');
    }
};
