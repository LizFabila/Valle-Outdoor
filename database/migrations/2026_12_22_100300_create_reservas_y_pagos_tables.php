<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reservas y pagos.
 * - La reserva NO guarda la actividad (sale de horario_id), ni el total
 *   (precio_unitario × cantidad_personas), ni datos del cliente (salen de usuarios).
 * - precio_unitario sí se guarda: es el precio cobrado ese día, no cambia si
 *   la actividad sube de precio después.
 * - No hay columna "estado": se calcula con el último pago y apartado_hasta.
 * - Un pago por cada comprobante subido, así queda el historial de intentos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 12)->nullable()->unique();   // VO-1042 (se asigna al crear)
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->unsignedInteger('horario_id');
            $table->date('fecha');
            $table->unsignedTinyInteger('cantidad_personas');
            $table->decimal('precio_unitario', 8, 2);
            $table->dateTime('apartado_hasta');                     // 24 h para pagar
            $table->dateTime('cancelada_en')->nullable();
            $table->timestamps();

            $table->foreign('horario_id')->references('id')->on('horarios');
            $table->index(['horario_id', 'fecha']);                 // cálculo de cupo
        });

        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
            $table->decimal('monto', 10, 2);                         // lo que dice el comprobante
            $table->string('referencia', 40)->nullable();
            $table->string('comprobante_ruta', 255);
            $table->string('comprobante_nombre', 150);
            $table->unsignedTinyInteger('estado_pago_id')->default(1);
            $table->unsignedTinyInteger('motivo_rechazo_id')->nullable();
            $table->foreignId('revisado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->dateTime('revisado_en')->nullable();
            $table->timestamps();

            $table->foreign('estado_pago_id')->references('id')->on('estados_pago');
            $table->foreign('motivo_rechazo_id')->references('id')->on('motivos_rechazo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
        Schema::dropIfExists('reservas');
    }
};
