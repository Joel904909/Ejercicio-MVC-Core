<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vendedores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->unique();
        });
        Schema::create('reglas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('desde')->unique();
            $table->unsignedSmallInteger('porcentaje');
        });
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendedor_id')->constrained('vendedores');
            $table->date('fecha')->index();
            $table->unsignedBigInteger('centavos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('reglas');
        Schema::dropIfExists('vendedores');
    }
};
