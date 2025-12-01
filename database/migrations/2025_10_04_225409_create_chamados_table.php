<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
    Schema::create('chamados', function (Blueprint $table) {
        $table->id();
        $table->string('protocolo')->unique();
        $table->foreignId('solicitante_id')->constrained('users');
        $table->string('leito_unidade');
        $table->string('tipo_coleta');
        $table->enum('prioridade', ['URGENTE','ROTINA'])->default('ROTINA');
        $table->enum('status', ['ABERTO','AGUARDANDO_COLETA','EM_ANDAMENTO','FINALIZADO', 'COLETANDO','CANCELADO'])
              ->default('ABERTO');
        $table->timestamp('fechado_em')->nullable();
        $table->timestamps();
    });
}
public function down(): void {
    Schema::dropIfExists('chamados');
}
};