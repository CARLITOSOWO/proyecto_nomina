<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('catalogo_giro_empresa', function (Blueprint $table) {
        //* AL CREAR MIGRACIONES POR DEFAULT TENEMOS EL CAMPO id PERO PODEMOS PERSONALIZAR EL NOMBRE USAMOS EL METODO unique() para indicar que sera unico     
            $table->id('id_giro_sector')->unique();
            $table->text('descripcion')->nullable;
            $table->boolean('activo')->default(true);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogo_giro_empresa');
    }
};
