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
 * @property string $tipo
 * @property int|null $id_area
 * 
 * @property Area|null $area
 * @property Prueba $prueba
 * @property Collection|PreguntaAdicional[] $pregunta_adicionals
 * @property Collection|Respuestum[] $respuesta
 * @property Collection|RespuestaAlumno[] $respuesta_alumnos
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
		'id_area' => 'int'
	];

	protected $fillable = [
		'id_prueba', // Añadimos id_prueba como fillable
        'id_pregunta', // Añadimos id_pregunta como fillable
		'pregunta_descripcion',
		'tipo',
		'id_area'
	];

	public function area()
	{
		return $this->belongsTo(Area::class, 'id_area');
	}

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}

	public function pregunta_adicionals()
	{
		return $this->hasMany(PreguntaAdicional::class, 'id_prueba');
	}

	public function respuesta()
	{
		return $this->hasMany(Respuestum::class, 'id_prueba');
	}

	public function respuesta_alumnos()
	{
		return $this->hasMany(RespuestaAlumno::class, 'id_prueba');
	}


	public function respuestas()
{
    return $this->hasMany(\App\Models\Respuestum::class, 'id_pregunta', 'id_pregunta');
}

}
