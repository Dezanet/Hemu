<?php

namespace App\Charts;

use App\Models\Chamado;
use Illuminate\Support\Facades\DB;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class ChamadosPorUrgenciaChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build()
    {
        // Ajuste os valores da coluna 'prioridade' conforme estiver no seu banco
        $dados = Chamado::select('prioridade', \DB::raw('COUNT(*) as total'))
            ->groupBy('prioridade')
            ->pluck('total', 'prioridade')
            ->toArray();

        return $this->chart->pieChart()
            ->setTitle('Chamados por Prioridade')
            ->setSubtitle('Distribuição por urgência no HEMU')
            ->addData(array_values($dados))
            ->setLabels(array_keys($dados));
    }
}
