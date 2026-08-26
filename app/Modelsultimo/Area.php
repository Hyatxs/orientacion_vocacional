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
 * @property Collection|Interpretacion[] $interpretacions
 * @property Collection|Preguntum[] $pregunta
 * @property Collection|PreguntaAdicional[] $pregunta_adicionals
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

	public function interpretacions()
	{
		return $this->hasMany(Interpretacion::class, 'id_area');
	}

	public function pregunta()
	{
		return $this->hasMany(Preguntum::class, 'id_area');
	}

	public function pregunta_adicionals()
	{
		return $this->hasMany(PreguntaAdicional::class, 'id_area');
	}
}
