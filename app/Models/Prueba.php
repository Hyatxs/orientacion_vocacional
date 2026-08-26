<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Prueba
 * 
 * @property int $id_prueba
 * @property string $titulo
 * @property string|null $descripcion
 * 
 * @property Collection|Area[] $areas
 * @property Collection|Contesto[] $contestos
 * @property Collection|Interpretacion[] $interpretacions
 * @property Collection|Preguntum[] $pregunta
 * @property Collection|PruebaAsignada[] $prueba_asignadas
 *
 * @package App\Models
 */
class Prueba extends Model
{
	protected $table = 'prueba';
	protected $primaryKey = 'id_prueba';
	public $timestamps = false;

	protected $fillable = [
		'titulo',
		'descripcion'
	];

	public function areas()
	{
		return $this->belongsToMany(Area::class, 'area_prueba', 'id_prueba', 'id_area')
					->withPivot('id');
	}

	public function contestos()
	{
		return $this->hasMany(Contesto::class, 'id_prueba');
	}

	public function interpretacions()
	{
		return $this->hasMany(Interpretacion::class, 'id_prueba');
	}

	public function pregunta()
	{
		return $this->hasMany(Preguntum::class, 'id_prueba');
	}

	public function prueba_asignadas()
	{
		return $this->hasMany(PruebaAsignada::class, 'id_prueba');
	}
	public function preguntas()
{
    return $this->hasMany(\App\Models\Preguntum::class, 'id_prueba', 'id_prueba');
}

}
