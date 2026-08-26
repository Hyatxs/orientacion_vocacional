<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RespuestaArea
 * 
 * @property int $id
 * @property int $id_respuesta
 * @property int $id_area
 * 
 * @property Respuestum $respuestum
 * @property Area $area
 *
 * @package App\Models
 */
class RespuestaArea extends Model
{
	protected $table = 'respuesta_area';
	public $timestamps = false;

	protected $casts = [
		'id_respuesta' => 'int',
		'id_area' => 'int'
	];

	protected $fillable = [
		'id_respuesta',
		'id_area'
	];

	public function respuestum()
	{
		return $this->belongsTo(Respuestum::class, 'id_respuesta');
	}

	public function area()
	{
		return $this->belongsTo(Area::class, 'id_area');
	}
}
