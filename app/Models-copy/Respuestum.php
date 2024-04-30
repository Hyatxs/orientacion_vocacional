<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Respuestum
 * 
 * @property int $id_prueba
 * @property int $id_pregunta
 * @property int $id_respuesta
 * @property int $valor
 * @property string $respuesta_descripcion
 * 
 * @property Preguntum $preguntum
 *
 * @package App\Models
 */
class Respuestum extends Model
{
	protected $table = 'respuesta';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int',
		'id_pregunta' => 'int',
		'id_respuesta' => 'int',
		'valor' => 'int'
	];

	protected $fillable = [
		'id_prueba',
		'id_pregunta',
		'id_respuesta',
		'valor',
		'respuesta_descripcion'
	];

	
	public function preguntum()
{
    return $this->belongsTo(Preguntum::class, 'id_prueba', 'id_prueba')
                ->whereColumn('pregunta.id_prueba', 'respuesta.id_prueba')
                ->whereColumn('pregunta.id_pregunta', 'respuesta.id_pregunta');
}

}
