<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RespuestaAdicional
 * 
 * @property int $id_respuesta_adicional
 * @property int $id_pregunta_adicional
 * @property int $id_prueba
 * @property int $respuesta_valor
 * @property string $respuesta_descripcion
 * 
 * @property PreguntaAdicional $pregunta_adicional
 *
 * @package App\Models
 */
class RespuestaAdicional extends Model
{
	protected $table = 'respuesta_adicional';
	protected $primaryKey = 'id_respuesta_adicional';
	public $timestamps = false;

	protected $casts = [
		'id_pregunta_adicional' => 'int',
		'id_prueba' => 'int',
		'respuesta_valor' => 'int'
	];

	protected $fillable = [
		'id_pregunta_adicional',
		'id_prueba',
		'respuesta_valor',
		'respuesta_descripcion'
	];

	public function pregunta_adicional()
	{
		return $this->belongsTo(PreguntaAdicional::class, 'id_pregunta_adicional');
	}
}
