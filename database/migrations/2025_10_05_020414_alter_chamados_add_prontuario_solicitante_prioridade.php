<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('chamados', function (Blueprint $table) {
            $table->string('prontuario', 30)->nullable()->after('solicitante_id');
            $table->string('solicitante_nome', 120)->nullable()->after('prontuario');
            $table->enum('prioridade', ['AMBULATORIAL','BAIXA','MEDIA','ALTA','URGENTE'])
                  ->default('BAIXA')->change();
        });
    }

    public function down(): void
    {
        Schema::table('chamados', function (Blueprint $table) {
            $table->dropColumn(['prontuario','solicitante_nome']);
            $table->enum('prioridade', ['URGENTE','ROTINA'])
                  ->default('ROTINA')->change();
        });
    }
};
