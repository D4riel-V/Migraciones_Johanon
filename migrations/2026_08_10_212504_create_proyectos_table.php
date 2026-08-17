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
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id('id_proyecto');
            $table->string('nombre_proyecto', 150);
            $table->text('funcionalidad_producto');
            $table->text('restricciones');
            $table->text('evolucion_previsible_sistema');
            $table->enum('estado',['Pendiente','En análisis','En diseño','En desarrollo','En pruebas','Bloqueado','En revisión',
                'Finalizado','Entregado','Cancelado']
            );
            $table->timestamps();
            $table->foreignId('id_cliente')->constrained('clientes','id_cliente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
