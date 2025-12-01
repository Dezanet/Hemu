<?php

namespace App\Charts;

use App\Models\Chamado;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\DB;

class ChamadosPorSemanaChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build()
    {
        // Agrupa chamados por ano+semana
        $semanas = Chamado::selectRaw('YEARWEEK(created_at) as semana, COUNT(*) as total')
            ->groupBy('semana')
            ->orderBy('semana')
            ->get();

        return $this->chart->lineChart()
            ->setTitle('Chamados Abertos por Semana')
            ->setSubtitle('Evolução semanal no HEMU')
            ->addData('Chamados', $semanas->pluck('total')->toArray())
            ->setLabels($semanas->pluck('semana')->toArray());
    }
}
