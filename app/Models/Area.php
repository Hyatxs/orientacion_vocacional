<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Area
 * 
 * @property int $id
 * @property string $descripcion
 * 
 * @property Collection|Prueba[] $pruebas
 * @property Collection|Contesto[] $contestos
 * @property Collection|Preguntum[] $pregunta
 * @property Collection|PreguntaAdicional[] $pregunta_adicionals
 * @property Collection|RespuestaArea[] $respuesta_areas
 *
 * @package App\Models
 */
class Area extends Model
{
	protected $table = 'area';
	public $timestamps = false;

	protected $fillable = [
		'descripcion'
	];

	public function pruebas()
	{
		return $this->belongsToMany(Prueba::class, 'area_prueba', 'id_area', 'id_prueba')
					->withPivot('id');
	}

	public function contestos()
	{
		return $this->hasMany(Contesto::class, 'id_area');
	}

	public function pregunta()
	{
		return $this->hasMany(Preguntum::class, 'id_area');
	}

	public function pregunta_adicionals()
	{
		return $this->hasMany(PreguntaAdicional::class, 'id_area');
	}

	public function respuesta_areas()
	{
		return $this->hasMany(RespuestaArea::class, 'id_area');
	}
}
