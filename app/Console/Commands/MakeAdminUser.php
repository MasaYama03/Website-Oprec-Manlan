<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ManlanAdmin;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class MakeAdminUser extends Command
{
    protected $signature = 'make:admin-user';
    protected $description = 'Create a new admin user for manlan_admin table';

    public function handle()
    {
        $nama = $this->ask('Nama');
        $email = $this->ask('Email');
        $password = $this->secret('Password');
        $npm = $this->ask('NPM');
        $jurusan = $this->ask('Jurusan');
        $sebagai = $this->ask('Sebagai (misal: admin, superadmin, panitia)');
        $kelas = $this->ask('Kelas (dummy)');
        $telepon = $this->ask('Telepon');
        $region = $this->ask('Region');
        $angkatan = $this->ask('Angkatan');

        // Tanggal lahir dengan retry
        $lahir = null;
        while (!$lahir) {
            $input = $this->ask('Tanggal Lahir (YYYY-MM-DD)');
            try {
                $lahir = Carbon::createFromFormat('Y-m-d', $input)->format('Y-m-d');
            } catch (\Exception $e) {
                $this->error("Format tanggal salah. Silakan masukkan ulang (YYYY-MM-DD).");
            }
        }

        $alamat = $this->ask('Alamat');
        $cv = $this->ask('CV (nama file)');
        $surat_lamaran = $this->ask('Surat Lamaran (nama file)');
        $rangkuman_nilai = $this->ask('Rangkuman Nilai (nama file)');
        $krs_upload = $this->ask('KRS Upload (nama file)');
        $ktm_upload = $this->ask('KTM Upload (nama file)');
        $sertifikat = $this->ask('Sertifikat (nama file)');

        // Enum ya/tidak/kosong
        $options = ['ya', 'tidak', ''];
        $seleksi_berkas = $this->choice('Seleksi Berkas', $options, 2);
        $seleksi_ujian = $this->choice('Seleksi Ujian', $options, 2);
        $seleksi_wawancara = $this->choice('Seleksi Wawancara', $options, 2);
        $seleksi_staff = $this->choice('Seleksi Staff', $options, 2);

        // Enum status peserta
        $statusOptions = ['proses', 'lulus', 'tidak'];
        $status_peserta = $this->choice('Status Peserta', $statusOptions, 0);

        $user = ManlanAdmin::create([
            'nama' => $nama,
            'email' => $email,
            'password' => Hash::make($password),
            'npm' => $npm,
            'jurusan' => $jurusan,
            'sebagai' => $sebagai,
            'foto' => 'default.jpg',
            'kelas' => $kelas,
            'telepon' => $telepon,
            'region' => $region,
            'angkatan' => $angkatan,
            'lahir' => $lahir,
            'alamat' => $alamat,
            'cv' => $cv,
            'surat_lamaran' => $surat_lamaran,
            'rangkuman_nilai' => $rangkuman_nilai,
            'krs_upload' => $krs_upload,
            'ktm_upload' => $ktm_upload,
            'sertifikat' => $sertifikat,
            'seleksi_berkas' => $seleksi_berkas,
            'seleksi_ujian' => $seleksi_ujian,
            'seleksi_wawancara' => $seleksi_wawancara,
            'seleksi_staff' => $seleksi_staff,
            'status_peserta' => $status_peserta,
        ]);

        $this->info("Admin user {$user->email} berhasil dibuat!");
    }
}
