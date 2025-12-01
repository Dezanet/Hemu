<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class RelatorioChamadosController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->validate([
            'status'          => ['nullable', 'string'],
            'prioridade'      => ['nullable', 'string'],
            'setor'           => ['nullable', 'string', 'max:120'],
            'data_inicio_de'  => ['nullable', 'date'],
            'data_inicio_ate' => ['nullable', 'date', 'after_or_equal:data_inicio_de'],
            'sort'            => ['nullable', 'string'],
            'dir'             => ['nullable', 'in:asc,desc'],
        ]);

        $sort = $f['sort'] ?? 'inicio_coleta_at';
        $dir  = $f['dir']  ?? 'desc';

        // Base
        $base = Chamado::query()->filtroRelatorio($f);

        // Métricas (clones para não sujar a query base)
        $aggQuery = (clone $base);

        $total = (clone $aggQuery)->count();

        $porStatus = (clone $aggQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $mediaMin = (clone $aggQuery)
            ->whereNotNull('inicio_coleta_at')
            ->whereNotNull('fim_coleta_at')
            ->select(DB::raw(
                'AVG(TIMESTAMPDIFF(MINUTE, inicio_coleta_at, fim_coleta_at)) as media_min'
            ))
            ->value('media_min');

        $slaMin = (int) (config('reports.sla_minutes', env('SLA_MINUTES', 60)));

        $slaDentro = (clone $aggQuery)
            ->where('status', 'FINALIZADO')
            ->whereNotNull('inicio_coleta_at')
            ->whereNotNull('fim_coleta_at')
            ->whereRaw(
                'TIMESTAMPDIFF(MINUTE, inicio_coleta_at, fim_coleta_at) <= ?',
                [$slaMin]
            )
            ->count();

        $finalizados = (clone $aggQuery)
            ->where('status', 'FINALIZADO')
            ->count();

        $slaPerc = $finalizados > 0
            ? round(($slaDentro / $finalizados) * 100, 1)
            : null;

        // 🔹 AGRUPAMENTO POR SETOR / LEITO (para o card de resumo)
        $porSetor = (clone $aggQuery)
            ->select('leito_unidade', DB::raw('COUNT(*) as total'))
            ->groupBy('leito_unidade')
            ->orderBy('leito_unidade')
            ->get();

        // Tabela da tela
        $chamados = $base
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('relatorios.chamados.index', [
            'chamados'   => $chamados,
            'f'          => $f,
            'sort'       => $sort,
            'dir'        => $dir,
            'total'      => $total,
            'porStatus'  => $porStatus,
            'mediaMin'   => $mediaMin,
            'slaMin'     => $slaMin,
            'slaPerc'    => $slaPerc,
            'porSetor'   => $porSetor, // 👈 agora existe de verdade
        ]);
    }

    public function exportCsv(Request $request)
    {
        // reutiliza as mesmas regras de filtro
        $f = $request->validate([
            'status'          => ['nullable', 'string'],
            'prioridade'      => ['nullable', 'string'],
            'setor'           => ['nullable', 'string', 'max:120'],
            'data_inicio_de'  => ['nullable', 'date'],
            'data_inicio_ate' => ['nullable', 'date', 'after_or_equal:data_inicio_de'],
            'sort'            => ['nullable', 'string'],
            'dir'             => ['nullable', 'in:asc,desc'],
        ]);

        $sort = $f['sort'] ?? 'inicio_coleta_at';
        $dir  = $f['dir']  ?? 'desc';

        $base = Chamado::query()->filtroRelatorio($f);

        $itens = $base->orderBy($sort, $dir)->get([
            'id',
            'protocolo',
            'prontuario',
            'solicitante_nome',
            'leito_unidade',
            'prioridade',
            'status',
            'inicio_coleta_at',
            'fim_coleta_at',
        ]);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="relatorio_chamados.csv"',
        ];

        $callback = function () use ($itens) {
            $out = fopen('php://output', 'w');

            // cabeçalho
            fputcsv($out, [
                'ID',
                'Protocolo',
                'Prontuário',
                'Solicitante',
                'Leito/Unidade',
                'Prioridade',
                'Status',
                'Início coleta',
                'Fim coleta',
            ], ';');

            foreach ($itens as $c) {
                fputcsv($out, [
                    $c->id,
                    $c->protocolo,
                    $c->prontuario,
                    $c->solicitante_nome,
                    $c->leito_unidade,
                    $c->prioridade,
                    $c->status,
                    optional($c->inicio_coleta_at)->format('d/m/Y H:i'),
                    optional($c->fim_coleta_at)->format('d/m/Y H:i'),
                ], ';');
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        // mesmos filtros de novo
        $f = $request->validate([
            'status'          => ['nullable', 'string'],
            'prioridade'      => ['nullable', 'string'],
            'setor'           => ['nullable', 'string', 'max:120'],
            'data_inicio_de'  => ['nullable', 'date'],
            'data_inicio_ate' => ['nullable', 'date', 'after_or_equal:data_inicio_de'],
            'sort'            => ['nullable', 'string'],
            'dir'             => ['nullable', 'in:asc,desc'],
        ]);

        $sort = $f['sort'] ?? 'inicio_coleta_at';
        $dir  = $f['dir']  ?? 'desc';

        $base = Chamado::query()->filtroRelatorio($f);

        // mesmas métricas do index
        $aggQuery = (clone $base);

        $total = (clone $aggQuery)->count();

        $porStatus = (clone $aggQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $mediaMin = (clone $aggQuery)
            ->whereNotNull('inicio_coleta_at')
            ->whereNotNull('fim_coleta_at')
            ->select(DB::raw(
                'AVG(TIMESTAMPDIFF(MINUTE, inicio_coleta_at, fim_coleta_at)) as media_min'
            ))
            ->value('media_min');

        $slaMin = (int) (config('reports.sla_minutes', env('SLA_MINUTES', 60)));

        $slaDentro = (clone $aggQuery)
            ->where('status', 'FINALIZADO')
            ->whereNotNull('inicio_coleta_at')
            ->whereNotNull('fim_coleta_at')
            ->whereRaw(
                'TIMESTAMPDIFF(MINUTE, inicio_coleta_at, fim_coleta_at) <= ?',
                [$slaMin]
            )
            ->count();

        $finalizados = (clone $aggQuery)
            ->where('status', 'FINALIZADO')
            ->count();

        $slaPerc = $finalizados > 0
            ? round(($slaDentro / $finalizados) * 100, 1)
            : null;

        // dados para o PDF (sem paginação)
        $itens = $base->orderBy($sort, $dir)->get([
            'id',
            'protocolo',
            'prontuario',
            'solicitante_nome',
            'leito_unidade',
            'prioridade',
            'status',
            'inicio_coleta_at',
            'fim_coleta_at',
        ]);

        $agora = now('America/Sao_Paulo')->format('d/m/Y H:i');

        $pdf = Pdf::loadView('relatorios.chamados.pdf', [
            'f'         => $f,
            'itens'     => $itens,
            'total'     => $total,
            'porStatus' => $porStatus,
            'mediaMin'  => $mediaMin,
            'slaMin'    => $slaMin,
            'slaPerc'   => $slaPerc,
            'geradoEm'  => $agora,
            'sort'      => $sort,
            'dir'       => $dir,
        ])->setPaper('a4', 'landscape');

        $filename = 'relatorio_chamados_' . now('America/Sao_Paulo')->format('Ymd_His') . '.pdf';

        return $pdf->stream($filename);
    }
}
