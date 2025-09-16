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
        Schema::create('manlan_admin', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('email', 80);
            $table->string('password', 200);
            $table->string('nama', 100);
            $table->string('jurusan', 200);
            $table->string('foto', 100);
            $table->string('npm', 25);
            $table->string('kelas', 25);
            $table->string('telepon', 50);
            $table->string('region', 100);
            $table->string('angkatan', 25);
            $table->string('lahir', 50);
            $table->text('alamat');
            $table->string('cv', 100);
            $table->string('surat_lamaran', 100);
            $table->string('rangkuman_nilai', 100);
            $table->string('krs_upload', 100);
            $table->string('ktm_upload', 100);
            $table->string('sertifikat', 100);
        });
        DB::statement("alter table \"manlan_admin\" add column \"sebagai\" enum_sebagai not null");
        DB::statement("alter table \"manlan_admin\" add column \"seleksi_berkas\" enum_ya_tidak_kosong not null");
        DB::statement("alter table \"manlan_admin\" add column \"seleksi_ujian\" enum_ya_tidak_kosong not null");
        DB::statement("alter table \"manlan_admin\" add column \"seleksi_wawancara\" enum_ya_tidak_kosong not null");
        DB::statement("alter table \"manlan_admin\" add column \"seleksi_staff\" enum_ya_tidak_kosong not null");
        DB::statement("alter table \"manlan_admin\" add column \"status_peserta\" enum_status_peserta not null");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manlan_admin');
    }
};
