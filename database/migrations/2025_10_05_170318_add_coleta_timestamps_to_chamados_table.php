<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('chamados', function (Blueprint $table) {
            $table->timestamp('inicio_coleta_at')->nullable()->after('status');
            $table->timestamp('fim_coleta_at')->nullable()->after('inicio_coleta_at');
        });
    }
    public function down(): void {
        Schema::table('chamados', function (Blueprint $table) {
            $table->dropColumn(['inicio_coleta_at','fim_coleta_at']);
        });
    }
};