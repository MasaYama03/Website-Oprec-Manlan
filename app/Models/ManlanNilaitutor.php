<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ManlanNilaitutor
 * 
 * @property int $id_nilaitutor
 * @property string $id_penilaian
 * @property string $nama
 * @property string $email
 * @property int $penyampaian
 * @property int $penguasaan
 * @property int $pengetahuan
 * @property int $kerapihan
 * @property int $ketegasan
 * @property USER-DEFINED $rekomendasi
 * @property string $nama_penilai
 *
 * @package App\Models
 */
class ManlanNilaitutor extends Model
{
	protected $table = 'manlan_nilaitutor';
	protected $primaryKey = 'id_nilaitutor';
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
		'rekomendasi',
		'nama_penilai'
	];
}
