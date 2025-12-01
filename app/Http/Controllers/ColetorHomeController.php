<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ColetorHomeController extends Controller
{
    public function __invoke(Request $request)
    {
        // Valores padrão (se a tabela ainda não existir)
        $counts = [
            'total_abertos' => 0,
            'por_urgencia'  => ['URGENTE' => 0, 'ROTINA' => 0, 'OUTROS' => 0],
        ];

        if (Schema::hasTable('chamados')) {
            // Descobre colunas existentes
            $statusCol = Schema::hasColumn('chamados', 'status') ? 'status' : null;
            $prioCol   = Schema::hasColumn('chamados', 'prioridade')
                        ? 'prioridade'
                        : (Schema::hasColumn('chamados', 'urgencia') ? 'urgencia'
                        : (Schema::hasColumn('chamados', 'priority') ? 'priority' : null));

            // Considera como "aberto" estes status (ajuste se usar outros)
            $abertos = ['AGUARDANDO_COLETA', 'EM_ANDAMENTO', 'ABERTO', 'COLETANDO'];

            $base = DB::table('chamados');
            if ($statusCol) {
                $base = $base->whereIn($statusCol, $abertos);
            }

            $counts['total_abertos'] = (clone $base)->count();

            if ($prioCol) {
                $q = DB::table('chamados');
                if ($statusCol) $q = $q->whereIn($statusCol, $abertos);

                $counts['por_urgencia']['URGENTE'] = (clone $q)->where($prioCol, 'URGENTE')->count();
                $counts['por_urgencia']['ROTINA']  = (clone $q)->where($prioCol, 'ROTINA')->count();
                $counts['por_urgencia']['OUTROS']  = (clone $q)->whereNotIn($prioCol, ['URGENTE','ROTINA'])->count();
            }
        }

        return view('dash.coletor', compact('counts'));
    }
}
