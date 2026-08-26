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
 * @property Collection|Contesto[] $contestos
 * @property Collection|Interpretacion[] $interpretacions
 * @property Collection|Preguntum[] $pregunta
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

	public function contestos()
	{
		return $this->hasMany(Contesto::class, 'id_prueba');
	}
	public function interpretacion()
	{
		return $this->hasOne(Interpretacion::class, 'id_prueba');
	}
	public function pregunta()
	{
		return $this->hasMany(Preguntum::class, 'id_prueba');
	}
}
