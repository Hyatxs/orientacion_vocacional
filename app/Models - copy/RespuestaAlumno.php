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
 * @property int $id_respuesta_contestada
 * 
 * @property Usuario $usuario
 * @property Preguntum $preguntum
 *
 * @package App\Models
 */
class RespuestaAlumno extends Model
{
	protected $table = 'respuesta_alumno';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'matricula_alumno' => 'int',
		'id_prueba' => 'int',
		'id_pregunta' => 'int',
		'id_respuesta_contestada' => 'int'
	];

	protected $fillable = [
		'matricula_alumno',
		'id_prueba',
		'id_pregunta',
		'id_respuesta_contestada'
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
