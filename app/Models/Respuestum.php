<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Respuestum
 *
 * @property int $id_prueba
 * @property int $id_pregunta
 * @property int $id_respuesta
 * @property int|null $valor
 * @property string $respuesta_descripcion
 *
 * @property Preguntum $preguntum
 * @property Collection|RespuestaArea[] $respuesta_areas
 *
 * @package App\Models
 */
class Respuestum extends Model
{
    protected $table = 'respuesta';
    protected $primaryKey = 'id_respuesta';
    public $timestamps = false;

    protected $casts = [
        'id_prueba' => 'int',
        'id_pregunta' => 'int',
        'valor' => 'int'
    ];

    protected $fillable = [
        'id_prueba',
        'id_pregunta',
        'valor',
        'respuesta_descripcion'
    ];

    public function preguntum()
    {
        return $this->belongsTo(Preguntum::class, 'id_prueba')
            ->where('pregunta.id_prueba', '=', 'respuesta.id_prueba')
            ->where('pregunta.id_pregunta', '=', 'respuesta.id_pregunta');
    }

    public function respuesta_area()
    {
        return $this->hasOne(RespuestaArea::class, 'id_respuesta', 'id_respuesta');
    }

    public function areas()
    {
        return $this->hasMany(\App\Models\RespuestaArea::class, 'id_respuesta', 'id_respuesta');
    }
}
