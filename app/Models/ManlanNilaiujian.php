<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ManlanNilaiujian
 * 
 * @property int $id_nilaiujian
 * @property int $id_penilaian
 * @property int $nilai_ujian
 *
 * @package App\Models
 */
class ManlanNilaiujian extends Model
{
	protected $table = 'manlan_nilaiujian';
	protected $primaryKey = 'id_nilaiujian';
	public $timestamps = false;

	protected $casts = [
		'id_penilaian' => 'int',
		'nilai_ujian' => 'int'
	];

	protected $fillable = [
		'id_penilaian',
		'nilai_ujian'
	];
	
	public function admin()
    {
        return $this->belongsTo(ManlanAdmin::class, 'id_penilaian', 'id_user');
    }

}	

