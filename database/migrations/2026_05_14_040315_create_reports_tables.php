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
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->string('nombre', 150);
            $table->string('tipo_reporte', 100);
            $table->json('filtros_json')->nullable();
            $table->timestamp('fecha_generacion')->useCurrent();
            $table->timestamps();
        });

        Schema::create('exportaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporte_id')->constrained('reportes')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->enum('formato', ['PDF', 'Excel', 'CSV']);
            $table->string('archivo', 255);
            $table->timestamp('fecha_exportacion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exportaciones');
        Schema::dropIfExists('reportes');
    }
};
