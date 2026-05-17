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
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->index();
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('marcas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->index();
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('modelos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marca_id')->constrained()->onDelete('cascade');
            $table->string('nombre', 100)->index();
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ubicaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->index();
            $table->string('edificio', 100)->nullable();
            $table->string('laboratorio', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('estados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('color', 20)->default('#000000');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->foreignId('marca_id')->constrained('marcas');
            $table->foreignId('modelo_id')->constrained('modelos');
            $table->foreignId('ubicacion_id')->constrained('ubicaciones');
            $table->foreignId('estado_id')->constrained('estados');
            $table->foreignId('usuario_responsable_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('codigo_interno', 50)->unique()->index();
            $table->string('serial', 100)->unique()->index();
            $table->string('nombre', 150)->index();
            $table->text('descripcion')->nullable();
            $table->date('fecha_compra')->nullable();
            $table->date('fecha_garantia')->nullable();
            $table->decimal('costo', 12, 2)->default(0.00);
            $table->string('proveedor', 150)->nullable();
            $table->text('observaciones')->nullable();
            $table->string('imagen', 255)->nullable();
            $table->boolean('activo')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
        Schema::dropIfExists('estados');
        Schema::dropIfExists('ubicaciones');
        Schema::dropIfExists('modelos');
        Schema::dropIfExists('marcas');
        Schema::dropIfExists('categorias');
    }
};
