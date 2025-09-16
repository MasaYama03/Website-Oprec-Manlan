<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ManlanNilaiprogrammer
 * 
 * @property int $id_nilaiprogrammer
 * @property string $id_penilaian
 * @property string $nama
 * @property string $email
 * @property string $ketepatan
 * @property string $kecepatan
 * @property USER-DEFINED $rekomendasi
 * @property string $nama_penilai
 *
 * @package App\Models
 */
class ManlanNilaiprogrammer extends Model
{
	protected $table = 'manlan_nilaiprogrammer';
	protected $primaryKey = 'id_nilaiprogrammer';
	public $timestamps = false;

	protected $casts = [
		'rekomendasi' => 'USER-DEFINED'
	];

	protected $fillable = [
		'id_penilaian',
		'nama',
		'email',
		'ketepatan',
		'kecepatan',
		'rekomendasi',
		'nama_penilai'
	];
}
