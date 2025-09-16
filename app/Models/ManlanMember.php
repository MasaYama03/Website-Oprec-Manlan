<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ManlanMember
 * 
 * @property int $id_member
 * @property string $gambar
 * @property string $nama
 * @property string $status
 *
 * @package App\Models
 */
class ManlanMember extends Model
{
	protected $table = 'manlan_member';
	protected $primaryKey = 'id_member';
	public $timestamps = false;

	protected $fillable = [
		'gambar',
		'nama',
		'status'
	];
}
