<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PreguntaAdicional
 * 
 * @property int $id_pregunta_adicional
 * @property int $id_prueba
 * @property int $id_pregunta_condicional
 * @property string $opcion
 * @property string $pregunta_descripcion
 * @property string $tipo
 * @property int|null $id_area
 * 
 * @property Area|null $area
 * @property Preguntum $preguntum
 * @property Collection|RespuestaAdicional[] $respuesta_adicionals
 * @property Collection|RespuestaAlumno[] $respuesta_alumnos
 *
 * @package App\Models
 */
class PreguntaAdicional extends Model
{
	protected $table = 'pregunta_adicional';
	protected $primaryKey = 'id_pregunta_adicional';
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int',
		'id_pregunta_condicional' => 'int',
		'id_area' => 'int'
	];

	protected $fillable = [
		'id_prueba',
		'id_pregunta_condicional',
		'opcion',
		'pregunta_descripcion',
		'tipo',
		'id_area'
	];

	public function area()
	{
		return $this->belongsTo(Area::class, 'id_area');
	}

	public function preguntum()
	{
		return $this->belongsTo(Preguntum::class, 'id_prueba')
					->where('pregunta.id_prueba', '=', 'pregunta_adicional.id_prueba')
					->where('pregunta.id_pregunta', '=', 'pregunta_adicional.id_pregunta_condicional');
	}

	public function respuesta_adicionals()
	{
		return $this->hasMany(RespuestaAdicional::class, 'id_pregunta_adicional');
	}

	public function respuesta_alumnos()
	{
		return $this->hasMany(RespuestaAlumno::class, 'id_pregunta_adicional');
	}
}
