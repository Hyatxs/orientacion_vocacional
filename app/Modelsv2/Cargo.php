<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Cargo
 * 
 * @property int $id
 * @property string $descripcion
 * 
 * @property Collection|Usuario[] $usuarios
 *
 * @package App\Models
 */
class Cargo extends Model
{
	protected $table = 'cargo';
    protected $primaryKey = 'id';  // Establecemos la clave primaria
   
    
	
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $fillable = [
		'descripcion'
	];

	public function usuarios()
	{
		return $this->hasMany(Usuario::class, 'rango');
	}
}
