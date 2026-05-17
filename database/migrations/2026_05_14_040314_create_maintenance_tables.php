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
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('tecnico_id')->constrained('users');
            $table->enum('tipo_mantenimiento', ['Preventivo', 'Correctivo', 'Predictivo']);
            $table->dateTime('fecha_programada');
            $table->dateTime('fecha_realizada')->nullable();
            $table->decimal('costo', 12, 2)->default(0.00);
            $table->text('descripcion_problema')->nullable();
            $table->text('solucion')->nullable();
            $table->text('observaciones')->nullable();
            $table->enum('estado', ['Pendiente', 'En Proceso', 'Completado', 'Cancelado'])->default('Pendiente');
            $table->timestamps();
        });

        Schema::create('historial_mantenimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mantenimiento_id')->constrained('mantenimientos')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('users');
            $table->string('accion', 100);
            $table->text('descripcion')->nullable();
            $table->timestamp('fecha')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_mantenimientos');
        Schema::dropIfExists('mantenimientos');
    }
};
