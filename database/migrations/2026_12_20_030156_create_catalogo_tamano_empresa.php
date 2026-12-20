<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   //* FUNCION PARA CORRER UNA MIGRACION 
    public function up(): void
    {
        Schema::create('catalogo_tamano_empresa', function (Blueprint $table) {
            $table->id('id_tamano_empresa');
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            
        });
    }

  //! FUNCION PARA REVERTIR UNA MIGRACION 
    public function down(): void
    {
        Schema::dropIfExists('catalogo_tamano_empresa');
    }
};
