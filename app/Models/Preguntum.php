<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Preguntum
 * 
 * @property int $id_prueba
 * @property int $id_pregunta
 * @property string $pregunta_descripcion
 * @property int $tipo
 * 
 * @property Prueba $prueba
 * @property Respuestum $respuestum
 * @property RespuestaAlumno $respuesta_alumnos
 *
 * @package App\Models
 */
class Preguntum extends Model
{
	protected $table = 'pregunta';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int',
		'id_pregunta' => 'int',
		'tipo' => 'int'
	];

	protected $fillable = [
		'pregunta_descripcion',
		'tipo'
	];

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}

	public function respuestum()
	{
		return $this->hasOne(Respuestum::class, 'id_prueba');
	}

	public function respuesta_alumnos()
	{
		return $this->hasOne(RespuestaAlumno::class, 'id_prueba');
	}
}
