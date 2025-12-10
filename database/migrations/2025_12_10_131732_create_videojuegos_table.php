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
        Schema::create('videojuegos', function (Blueprint $table) {
            $table->id();
            //5 campos adicionales
            $table->string('titulo');                   //Texto
            $table->string('plataforma');
            $table->string('desarrollador');
            $table->decimal('precio', 8, 2);            //Número decimal
            $table->date('fecha_lanzamiento');          //Fecha
            $table->integer('puntuacion')->nullable();  //Número entero

            $table->timestamps(); //created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videojuegos');
    }
};
