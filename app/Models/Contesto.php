<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Contesto
 * 
 * @property int $id
 * @property int $id_alumno
 * @property int $id_prueba
 * @property int $evaluacion
 * 
 * @property Usuario $usuario
 * @property Prueba $prueba
 *
 * @package App\Models
 */
class Contesto extends Model
{
	protected $table = 'contesto';
	public $timestamps = false;

	protected $casts = [
		'id_alumno' => 'int',
		'id_prueba' => 'int',
		'evaluacion' => 'int'
	];

	protected $fillable = [
		'id_alumno',
		'id_prueba',
		'evaluacion'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'id_alumno');
	}

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}
}
