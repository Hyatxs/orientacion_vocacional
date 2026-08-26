<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Interpretacion
 * 
 * @property int $id
 * @property int $id_prueba
 * @property int $rango
 * @property string $resultado
 * @property int|null $id_area
 * 
 * @property Area|null $area
 * @property Prueba $prueba
 * @property Collection|Contesto[] $contestos
 *
 * @package App\Models
 */
class Interpretacion extends Model
{
	protected $table = 'interpretacion';
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int',
		'rango' => 'int',
		'id_area' => 'int'
	];

	protected $fillable = [
		'id_prueba',
		'rango',
		'resultado',
		'id_area'
	];

	public function area()
	{
		return $this->belongsTo(Area::class, 'id_area');
	}

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}

	public function contestos()
	{
		return $this->hasMany(Contesto::class, 'id_interpretacion');
	}
}
