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
 * @property string $id_alumno
 * @property int $id_prueba
 * @property int $evaluacion
 * @property int|null $id_interpretacion
 * 
 * @property Usuario $usuario
 * @property Prueba $prueba
 * @property Interpretacion|null $interpretacion
 *
 * @package App\Models
 */
class Contesto extends Model
{
	protected $table = 'contesto';
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int',
		'evaluacion' => 'int',
		'id_interpretacion' => 'int'
	];

	protected $fillable = [
		'id_alumno',
		'id_prueba',
		'evaluacion',
		'id_interpretacion'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'id_alumno', 'matricula');
	}

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}

	public function interpretacion()
	{
		return $this->belongsTo(Interpretacion::class, 'id_interpretacion');
	}
}
