<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PruebaAsignada
 * 
 * @property int $id
 * @property string $matricula_alumno
 * @property int $id_prueba
 * @property Carbon|null $created_at
 * 
 * @property Prueba $prueba
 *
 * @package App\Models
 */
class PruebaAsignada extends Model
{
	protected $table = 'prueba_asignada';
	public $timestamps = false;

	protected $casts = [
		'id_prueba' => 'int'
	];

	protected $fillable = [
		'matricula_alumno',
		'id_prueba'
	];

	public function prueba()
	{
		return $this->belongsTo(Prueba::class, 'id_prueba');
	}
}
