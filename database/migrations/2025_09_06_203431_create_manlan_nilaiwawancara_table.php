<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('manlan_nilaiwawancara', function (Blueprint $table) {
            $table->increments('id_nilaiwawancara');
            $table->string('id_penilaian', 100);
            $table->string('nama', 100);
            $table->string('email', 100);
            $table->text('komentar');
            $table->string('nama_penilai', 50);
        });
        DB::statement("alter table \"manlan_nilaiwawancara\" add column \"rekomendasi\" enum_ya_tidak not null");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manlan_nilaiwawancara');
    }
};
