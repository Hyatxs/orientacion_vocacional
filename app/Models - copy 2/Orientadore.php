<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Orientadore
 * 
 * @property string $nombre
 * @property string $unidad_academica
 *
 * @package App\Models
 */
class Orientadore extends Model
{
	protected $table = 'orientadores';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'nombre',
		'unidad_academica'
	];
}
