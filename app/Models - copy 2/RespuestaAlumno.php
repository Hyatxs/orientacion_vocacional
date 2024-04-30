<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RespuestaAlumno
 * 
 * @property int $matricula_alumno
 * @property int $id_prueba
 * @property int $id_pregunta
 * @property int $opcion_id
 * @property string $respuesta_texto
 * @property int $id
 * 
 * @property Usuario $usuario
 * @property Preguntum $preguntum
 *
 * @package App\Models
 */
class RespuestaAlumno extends Model
{
	protected $table = 'respuesta_alumno';
	public $timestamps = false;

	protected $casts = [
		'matricula_alumno' => 'int',
		'id_prueba' => 'int',
		'id_pregunta' => 'int',
		'opcion_id' => 'int'
	];

	protected $fillable = [
		'matricula_alumno',
		'id_prueba',
		'id_pregunta',
		'opcion_id',
		'respuesta_texto'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'matricula_alumno');
	}

	public function preguntum()
	{
		return $this->belongsTo(Preguntum::class, 'id_prueba')
					->where('pregunta.id_prueba', '=', 'respuesta_alumno.id_prueba')
					->where('pregunta.id_pregunta', '=', 'respuesta_alumno.id_pregunta');
	}
}
