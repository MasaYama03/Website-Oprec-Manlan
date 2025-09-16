<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ManlanNilaiwawancara
 * 
 * @property int $id_nilaiwawancara
 * @property string $id_penilaian
 * @property string $nama
 * @property string $email
 * @property string $komentar
 * @property USER-DEFINED $rekomendasi
 * @property string $nama_penilai
 *
 * @package App\Models
 */
class ManlanNilaiwawancara extends Model
{
	protected $table = 'manlan_nilaiwawancara';
	protected $primaryKey = 'id_nilaiwawancara';
	public $timestamps = false;

	protected $casts = [
		'rekomendasi' => 'USER-DEFINED'
	];

	protected $fillable = [
		'id_penilaian',
		'nama',
		'email',
		'komentar',
		'rekomendasi',
		'nama_penilai'
	];
}
