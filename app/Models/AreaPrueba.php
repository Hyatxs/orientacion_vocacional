<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AreaPrueba
 * 
 * @property int $id
 * @property int $id_area
 * @property int $id_prueba
 * 
 * @property Area $area
 * @property Prueba $prueba
 *
 * @package App\Models
 */
class AreaPrueba extends Model
{
	protected $table = 'area_prueba';
	public $timestamps = false;

	protected $casts = [
		'id_area' => 'int',
		'id_prueba' => 'int'
	];

	protected $fillable = [
		'id_area',
		'id_prueba'
	];

	public function area()
	{
		return $this->belongsTo(Area::class, 'id_area');
	}

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}
}
