<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RespuestaAlumno
 * 
 * @property int $id
 * @property string $matricula_alumno
 * @property int $id_prueba
 * @property int|null $id_pregunta
 * @property int|null $opcion_id
 * @property string|null $respuesta_texto
 * @property int|null $id_pregunta_adicional
 * @property string|null $orientador
 * @property Carbon|null $created_at
 * 
 * @property Usuario $usuario
 * @property Preguntum $preguntum
 * @property PreguntaAdicional|null $pregunta_adicional
 *
 * @package App\Models
 */
class RespuestaAlumno extends Model
{
	protected $table = 'respuesta_alumno';
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int',
		'id_pregunta' => 'int',
		'opcion_id' => 'int',
		'id_pregunta_adicional' => 'int'
	];

	protected $fillable = [
		'matricula_alumno',
		'id_prueba',
		'id_pregunta',
		'opcion_id',
		'respuesta_texto',
		'id_pregunta_adicional',
		'orientador'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'matricula_alumno', 'matricula');
	}

	public function preguntum()
	{
		return $this->belongsTo(Preguntum::class, 'id_prueba')
					->where('pregunta.id_prueba', '=', 'respuesta_alumno.id_prueba')
					->where('pregunta.id_pregunta', '=', 'respuesta_alumno.id_pregunta');
	}

	public function pregunta_adicional()
	{
		return $this->belongsTo(PreguntaAdicional::class, 'id_pregunta_adicional');
	}
	public function respuestum()
    {
        return $this->belongsTo(Respuestum::class, 'opcion_id', 'id_respuesta');
    }
	public function respuestaAdicional()
	{
		return $this->hasOne(RespuestaAdicional::class, 'id_respuesta_adicional', 'opcion_id');
	}
	public function tutorInfo()
	{
		return $this->belongsTo(Orientadore::class, 'tutor');
	}
	public function interpretacion()
    {
        return $this->hasOne(Interpretacion::class, 'id_prueba', 'id_prueba')
            ->where('matricula_alumno', $this->matricula_alumno);
    }
    public function contesto()
    {
        return $this->hasOne(Contesto::class, 'id_alumno', 'matricula_alumno')
            ->where('id_prueba', $this->id_prueba);
    }
}
