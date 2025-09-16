<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ManlanNilaistaff
 * 
 * @property int $id_nilaistaff
 * @property string $id_penilaian
 * @property string $nama
 * @property string $email
 * @property int $penyampaian
 * @property int $penguasaan
 * @property int $pengetahuan
 * @property int $kerapihan
 * @property int $ketegasan
 * @property string $komentar
 * @property USER-DEFINED $rekomendasi
 * @property string $nama_penilai
 *
 * @package App\Models
 */
class ManlanNilaistaff extends Model
{
	protected $table = 'manlan_nilaistaff';
	protected $primaryKey = 'id_nilaistaff';
	public $timestamps = false;

	protected $casts = [
		'penyampaian' => 'int',
		'penguasaan' => 'int',
		'pengetahuan' => 'int',
		'kerapihan' => 'int',
		'ketegasan' => 'int',
		'rekomendasi' => 'USER-DEFINED'
	];

	protected $fillable = [
		'id_penilaian',
		'nama',
		'email',
		'penyampaian',
		'penguasaan',
		'pengetahuan',
		'kerapihan',
		'ketegasan',
		'komentar',
		'rekomendasi',
		'nama_penilai'
	];
}
