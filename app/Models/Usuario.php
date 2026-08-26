<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class Usuario
 * 
 * @property int $id
 * @property string|null $matricula
 * @property string|null $correo
 * @property string $nombre
 * @property int $rango
 * @property string|null $bloque
 * @property string $unidad_academica
 * @property string|null $seccion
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
	public $timestamps = false;

	protected $casts = [
		'rango' => 'int'
	];

	protected $fillable = [
		'matricula',
		'correo',
		'nombre',
		'rango',
		'bloque',
		'unidad_academica',
		'seccion'
	];

	public function cargo()
	{
		return $this->belongsTo(Cargo::class, 'rango');
	}

	public function contestos()
	{
		return $this->hasMany(Contesto::class, 'id_alumno', 'matricula');
	}

	public function respuesta_alumnos()
	{
		return $this->hasMany(RespuestaAlumno::class, 'matricula_alumno', 'matricula');
	}
	public function getAuthPassword()
    {
        return null;
    }
	// Método para verificar si es administrador
    public function isAdmin()
    {
        return $this->rango === 1; // Admin
    }
    // Método para verificar si es orientador
    public function isOrientador()
    {
        return $this->rango === 3; // Orientador
    }
    // Método para verificar si es tutor
    public function isTutor()
    {
        return $this->rango === 4; // Tutor
    }
}
