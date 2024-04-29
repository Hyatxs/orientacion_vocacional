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
 * @property RespuestaAlumno $respuesta_alumno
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

	public function respuesta_alumno()
	{
		return $this->hasOne(RespuestaAlumno::class, 'matricula_alumno');
	}
	public function getAuthPassword()
    {
        return null;
    }
}



