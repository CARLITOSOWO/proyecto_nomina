<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoPrioridad extends Model
{
    //?DEFINIMOS EL NOMBRE DE LA TABLA PARA EL MODELO 
    protected $table = 'catalogo_prioridad';
    //? DEFINIMOS LA LLAVE PRIMARIA 
    protected $primaryKey = 'id_prioridad';

    protected $fillable = [ 
        'descripcion',
        'activo'
    ];

      //? Desactivamos el registro automático de fechas
    public $timestamps = false;

    //? CREAMOS UN FUNCION LA CUAL CONVIERTE AUTOMATICAMENTE EL CAMPO activo  DE LA BD A UN VALOR BOOLENAO DE PHP 
    protected function casts(): array{
        return [ 
            'activo' => 'boolean',
        ];
    }
}
