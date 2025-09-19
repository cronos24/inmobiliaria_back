<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inmuebles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ciudad_id')->constrained('ciudades')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('direccion');
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->unsignedTinyInteger('habitaciones');
            $table->unsignedTinyInteger('banos');
            $table->enum('tipo_consignacion', ['arriendo', 'venta']);
            $table->unsignedBigInteger('valor_arriendo')->nullable();
            $table->unsignedBigInteger('valor_venta')->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('inmuebles');
    }
};
