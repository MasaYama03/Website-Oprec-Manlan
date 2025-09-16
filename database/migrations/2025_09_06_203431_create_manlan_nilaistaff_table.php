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
        Schema::create('manlan_nilaistaff', function (Blueprint $table) {
            $table->increments('id_nilaistaff');
            $table->string('id_penilaian', 100);
            $table->string('nama', 100);
            $table->string('email', 100);
            $table->integer('penyampaian');
            $table->integer('penguasaan');
            $table->integer('pengetahuan');
            $table->integer('kerapihan');
            $table->integer('ketegasan');
            $table->text('komentar');
            $table->string('nama_penilai', 100);
        });
        DB::statement("alter table \"manlan_nilaistaff\" add column \"rekomendasi\" enum_ya_tidak_kosong not null");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manlan_nilaistaff');
    }
};
