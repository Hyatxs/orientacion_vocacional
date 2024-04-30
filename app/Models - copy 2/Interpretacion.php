<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Interpretacion
 * 
 * @property int $id_prueba
 * @property int $rango
 * @property string $resultado
 * 
 * @property Prueba $prueba
 *
 * @package App\Models
 */
class Interpretacion extends Model
{
	protected $table = 'interpretacion';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int',
		'rango' => 'int'
	];

	protected $fillable = [
		'id_prueba',
		'rango',
		'resultado'
	];

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}
}
