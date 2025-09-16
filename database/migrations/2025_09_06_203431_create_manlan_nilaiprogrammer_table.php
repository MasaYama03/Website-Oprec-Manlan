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
        Schema::create('manlan_nilaiprogrammer', function (Blueprint $table) {
            $table->increments('id_nilaiprogrammer');
            $table->string('id_penilaian', 100);
            $table->string('nama', 100);
            $table->string('email', 100);
            $table->string('ketepatan', 100);
            $table->string('kecepatan', 100);
            $table->string('nama_penilai', 100);
        });
        DB::statement("alter table \"manlan_nilaiprogrammer\" add column \"rekomendasi\" enum_ya_tidak not null");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manlan_nilaiprogrammer');
    }
};
