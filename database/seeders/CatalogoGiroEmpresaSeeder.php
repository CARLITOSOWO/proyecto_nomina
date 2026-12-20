<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
//? PARA UN SEEDER IMPORTAMOS EL MODELO A DONDE VAMOS A REALIZAR LOS REGISTROS
use App\Models\CatalogoGiroEmpresa;

class CatalogoGiroEmpresaSeeder extends Seeder
{
    //?FUNCION PARA EJECUTAR EL SEEDER EN LA BASE DE DATOS 
    public function run(): void {
        //? CREAMOS UN ARREGLO CON LOS DATOS QUE VAMOS A REGISTRAR EN LA TABLA 
        $giros = [ 
            'Tecnologia',
            'Construccion',
            'Servicios Financieros',
            'Manufactura',
            'Comercio',
            'Recursos Humanos',
            'Salud',
            'Educacion',
            'Transporte',
            'Telecomunicaciones',
        ];

        //? CREAMOS UN FOREACH PARA RECORRE EL ARREGLO 
        //? UTILIZAMOS firstOrCreate() EL CUAL REALIZA LA SIGUIENTES ACCIONES 
        //? BUSCA SI YA EXITE UN REGISTRO CON ESA DESCRIPCION
        //? SI YA EXISTE LO DEVUELVE SON INSERTAR OTRO 
        //? SI NO EXISTE CREA EL REGISTRO CON activo = true 
        foreach ($giros as $giroEmpresa) {
            CatalogoGiroEmpresa::firstOrCreate(
                [
                    'descripcion' => $giroEmpresa 

                ],
                [ 
                    'activo' => true,
                ]
            );
        }
    }
}
