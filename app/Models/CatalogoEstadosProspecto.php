<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoEstadosProspecto extends Model
{
     //?DEFINIMOS EL NOMBRE DE LA TABLA PARA EL MODELO 
    protected $table = 'catalogo_estados_prospecto';
    //? DEFINIMOS LA LLAVE PRIMARIA 
    protected $primaryKey = 'id_estado_prospecto';

    protected $fillable = [ 
        'descripcion',
        'prospecto_o_cliente',
        'documentos',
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
