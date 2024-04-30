<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

/**
 * Class Usuario
 * 
 * @property int $matricula
 * @property string $correo
 * @property string $nombre
 * @property int $rango
 * @property string $bloque
 * @property string $unidad_academica
 * 
 * @property Cargo $cargo
 * @property Collection|Contesto[] $contestos
 * @property Collection|RespuestaAlumno[] $respuesta_alumnos
 *
 * @package App\Models
 */
class Usuario extends Authenticatable
{
	use HasApiTokens, HasFactory, Notifiable;



	protected $table = 'usuario';
	protected $primaryKey = 'matricula';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'matricula' => 'int',
		'rango' => 'int'
	];

	protected $fillable = [
		'correo',
		'nombre',
		'rango',
		'bloque',
		'unidad_academica'
	];

	public function cargo()
	{
		return $this->belongsTo(Cargo::class, 'rango');
	}

	public function contestos()
	{
		return $this->hasMany(Contesto::class, 'id_alumno');
	}

	public function respuesta_alumnos()
	{
		return $this->hasMany(RespuestaAlumno::class, 'matricula_alumno');
	}
	public function getAuthPassword()
    {
        return null;
    }
}
