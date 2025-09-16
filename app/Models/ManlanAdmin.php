<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Class ManlanAdmin
 * 
 * @property int $id_user
 * @property string $email
 * @property string $password
 * @property string $nama
 * @property string $jurusan
 * @property USER-DEFINED $sebagai
 * @property string $foto
 * @property string $npm
 * @property string $kelas
 * @property string $telepon
 * @property string $region
 * @property string $angkatan
 * @property string $lahir
 * @property string $alamat
 * @property string $cv
 * @property string $surat_lamaran
 * @property string $rangkuman_nilai
 * @property string $krs_upload
 * @property string $ktm_upload
 * @property string $sertifikat
 * @property USER-DEFINED $seleksi_berkas
 * @property USER-DEFINED $seleksi_ujian
 * @property USER-DEFINED $seleksi_wawancara
 * @property USER-DEFINED $seleksi_staff
 * @property USER-DEFINED $status_peserta
 *
 * @package App\Models
 */
class ManlanAdmin extends Authenticatable
{
	protected $table = 'manlan_admin';
	protected $primaryKey = 'id_user';
	public $timestamps = false;
	/**
	 * harusnya bagian colum sebagai ini USER-DEFINED juga tpi karena untuk testing insert di bagian terminal laravel maka harus berupa string
	 */
	// protected $casts = [
	// 	'sebagai' => 'string',
	// 	'seleksi_berkas' => 'USER-DEFINED',
	// 	'seleksi_ujian' => 'USER-DEFINED',
	// 	'seleksi_wawancara' => 'USER-DEFINED',
	// 	'seleksi_staff' => 'USER-DEFINED',
	// 	'status_peserta' => 'USER-DEFINED'
	// ];

	// protected $hidden = [
	// 	'password'
	// ];

	protected $fillable = [
        'email',
        'password',
        'nama',
        'jurusan',
        'sebagai',
        'foto',
        'npm',
        'kelas',
        'telepon',
        'region',
        'angkatan',
        'lahir',
        'alamat',
        'cv',
        'surat_lamaran',
        'rangkuman_nilai',
        'krs_upload',
        'ktm_upload',
        'sertifikat',
        'seleksi_berkas',
        'seleksi_ujian',
        'seleksi_wawancara',
        'seleksi_staff',
        'status_peserta'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'sebagai' => 'string',
        'kelas' => 'string',
        'telepon' => 'string',
        'region' => 'string',
        'angkatan' => 'string',
        'lahir' => 'date',
        'alamat' => 'string',
        'foto' => 'string',
        'cv' => 'string',
        'surat_lamaran' => 'string',
        'rangkuman_nilai' => 'string',
        'krs_upload' => 'string',
        'ktm_upload' => 'string',
        'sertifikat' => 'string',
    ];

    // Daftar enum untuk validasi
    protected static $statusEnum = ['proses', 'lulus', 'tidak'];
    protected static $yaTidakKosongEnum = ['ya', 'tidak', ''];

    public function setStatusPesertaAttribute($value)
    {
        if (!in_array($value, self::$statusEnum)) {
            throw new \InvalidArgumentException("Nilai status_peserta tidak valid: {$value}");
        }
        $this->attributes['status_peserta'] = $value;
    }

    public function setSeleksiBerkasAttribute($value)
    {
        if (!in_array($value, self::$yaTidakKosongEnum)) {
            throw new \InvalidArgumentException("Nilai seleksi_berkas tidak valid: {$value}");
        }
        $this->attributes['seleksi_berkas'] = $value;
    }

    // Ulangi set mutator untuk seleksi_ujian, seleksi_wawancara, seleksi_staff
    public function setSeleksiUjianAttribute($value)
    {
        if (!in_array($value, self::$yaTidakKosongEnum)) {
            throw new \InvalidArgumentException("Nilai seleksi_ujian tidak valid: {$value}");
        }
        $this->attributes['seleksi_ujian'] = $value;
    }

    public function setSeleksiWawancaraAttribute($value)
    {
        if (!in_array($value, self::$yaTidakKosongEnum)) {
            throw new \InvalidArgumentException("Nilai seleksi_wawancara tidak valid: {$value}");
        }
        $this->attributes['seleksi_wawancara'] = $value;
    }

    public function setSeleksiStaffAttribute($value)
    {
        if (!in_array($value, self::$yaTidakKosongEnum)) {
            throw new \InvalidArgumentException("Nilai seleksi_staff tidak valid: {$value}");
        }
        $this->attributes['seleksi_staff'] = $value;
    }
    
    public function getUserName(): string
    {
        return $this->nama; // kolom di DB kamu adalah 'nama'
    }

    public function nilaiUjian()
    {
        return $this->hasOne(ManlanNilaiUjian::class, 'id_penilaian', 'id_user');
    }

}