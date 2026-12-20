<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     //* FUNCION PARA CORRER UNA MIGRACION 
    public function up(): void
    {
        Schema::create('catalogo_servicios', function (Blueprint $table) {
            $table->id('id_servicios_interes');
            $table->text('descripcion')->nullable();
            $table->boolean('documentos')->default(false);
            $table->boolean('activo')->default(true);

        });
    }

     //! FUNCION PARA REVERTIR UNA MIGRACION 
    public function down(): void
    {
        Schema::dropIfExists('catalogo_servicios');
    }
};
