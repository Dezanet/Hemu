<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Support\Facades\DB;
use App\Charts\ChamadosPorUrgenciaChart;
use App\Charts\ChamadosPorSemanaChart;

class GerenteHomeController extends Controller
{
    public function index(
        ChamadosPorUrgenciaChart $urgenciaChart,
        ChamadosPorSemanaChart $semanaChart
    ) {
        // Quantidade de chamados por prioridade (vindo do banco)
        $porUrgenciaDb = Chamado::select('prioridade', DB::raw('COUNT(*) as total'))
            ->groupBy('prioridade')
            ->pluck('total', 'prioridade')
            ->toArray();

        // Garante que todas as prioridades existam, mesmo que 0
        $defaultsUrg = [
            'AMBULATORIAL' => 0,
            'BAIXA'        => 0,
            'MEDIA'        => 0,
            'ALTA'         => 0,
            'URGENTE'      => 0,
        ];

        // Mescla as que vieram do banco com o default
        $porUrgencia = array_merge($defaultsUrg, $porUrgenciaDb);

        // Monta o array de contadores para os cards do dashboard
        $counts = [
            'total_abertos' => Chamado::where('status', 'ABERTO')->count(),
            'por_urgencia'  => $porUrgencia,
        ];

        return view('dash.gerente', [
            'counts'        => $counts,
            'urgenciaChart' => $urgenciaChart->build(),
            'semanaChart'   => $semanaChart->build(),
        ]);
    }
}
