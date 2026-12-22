<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogos: valores fijos que se repetirían como texto en muchas filas.
 * Tenerlos en su propia tabla evita escribir el mismo dato de varias formas (3FN).
 * Los valores que el sistema necesita para funcionar se insertan aquí mismo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('nombre', 30)->unique();          // cliente, administrador
        });

        Schema::create('zonas', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('nombre', 80)->unique();
            $table->string('descripcion', 255)->nullable();
        });

        Schema::create('categorias', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('nombre', 40)->unique();          // Rapel, Kayak...
            $table->string('slug', 40)->unique();
        });

        Schema::create('dias_semana', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();    // 1 = lunes ... 7 = domingo (ISO)
            $table->string('nombre', 10)->unique();
        });

        Schema::create('requisitos', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('descripcion', 120)->unique();
        });

        Schema::create('estados_pago', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('clave', 30)->unique();
            $table->string('nombre', 40);
        });

        Schema::create('motivos_rechazo', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('descripcion', 150)->unique();
        });

        Schema::create('estados_opinion', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('clave', 30)->unique();
            $table->string('nombre', 40);
        });

        DB::table('roles')->insert([['id' => 1, 'nombre' => 'cliente'], ['id' => 2, 'nombre' => 'administrador']]);

        DB::table('dias_semana')->insert(collect(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'])
            ->map(fn ($d, $i) => ['id' => $i + 1, 'nombre' => $d])->all());

        DB::table('estados_pago')->insert([
            ['id' => 1, 'clave' => 'en_revision', 'nombre' => 'En revisión'],
            ['id' => 2, 'clave' => 'aprobado', 'nombre' => 'Aprobado'],
            ['id' => 3, 'clave' => 'rechazado', 'nombre' => 'Rechazado'],
        ]);

        DB::table('estados_opinion')->insert([
            ['id' => 1, 'clave' => 'en_revision', 'nombre' => 'En revisión'],
            ['id' => 2, 'clave' => 'publicada', 'nombre' => 'Publicada'],
            ['id' => 3, 'clave' => 'oculta', 'nombre' => 'Oculta'],
        ]);

        DB::table('motivos_rechazo')->insert([
            ['descripcion' => 'El monto del comprobante no coincide con el total.'],
            ['descripcion' => 'El comprobante es ilegible.'],
            ['descripcion' => 'No se encontró el depósito en la cuenta.'],
        ]);
    }

    public function down(): void
    {
        foreach (['estados_opinion', 'motivos_rechazo', 'estados_pago', 'requisitos', 'dias_semana', 'categorias', 'zonas', 'roles'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
