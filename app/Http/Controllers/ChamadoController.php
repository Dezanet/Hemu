<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ChamadoController extends Controller
{
    
    public function index(Request $request)
    {
        $status = $request->get('status'); 

        $abertos = ['AGUARDANDO_COLETA', 'COLETANDO', 'ABERTO'];

        $base = Chamado::query();

        if ($status) {
            $base->where('status', $status);
        } else {
            $base->whereIn('status', $abertos);
        }

        $chamados = $base->latest()->paginate(10);

        
        $total = Chamado::whereIn('status', $abertos)->count();

        
        $urgentes = Chamado::whereIn('status', $abertos)
            ->whereIn('prioridade', ['URGENTE', 'ALTA'])
            ->count();

        
        $rotina = Chamado::whereIn('status', $abertos)
            ->whereIn('prioridade', ['AMBULATORIAL', 'BAIXA', 'MEDIA'])
            ->count();

        $outros = max(0, $total - $urgentes - $rotina);

        return view('chamados.index', compact(
            'status', 'chamados', 'total', 'urgentes', 'rotina', 'outros'
        ));
    }

    
    public function create()
    {
        $setores     = ['Unidade A','Unidade B','Unidade C','UTI'];
        $prioridades = ['BAIXA','MEDIA','ALTA','URGENTE','AMBULATORIAL'];

        return view('chamados.create', compact('setores','prioridades'));
    }

    
    public function store(Request $request)
    {
        
        $data = $request->validate([
            'prontuario'       => ['required','string','min:1','max:30'],
            'setor'            => ['required', Rule::in(['Unidade A','Unidade B','Unidade C','UTI'])],
            'tipo_coleta'      => ['nullable','string','min:3','max:120'],
            'prioridade'       => ['required', Rule::in(['BAIXA','MEDIA','ALTA','URGENTE','AMBULATORIAL'])],
            'solicitante_nome' => ['required','string','min:3','max:120'],
        ]);

        $userId = (int) $request->user()->id;

        
        $prefix = 'HEMU-'.now()->format('Ymd').'-';
        $maxNum = (int) DB::table('chamados')
            ->where('protocolo', 'like', $prefix.'%')
            ->selectRaw("COALESCE(MAX(CAST(SUBSTRING(protocolo, LENGTH(?) + 1) AS UNSIGNED)), 0) AS maxnum", [$prefix])
            ->value('maxnum');

        $protocolo = $prefix . str_pad((string)($maxNum + 1), 4, '0', STR_PAD_LEFT);

        
        Chamado::create([
            'protocolo'        => $protocolo,
            'solicitante_id'   => $userId,
            'prontuario'       => $data['prontuario'],
            'solicitante_nome' => $data['solicitante_nome'],
            'leito_unidade'    => $data['setor'],
            'tipo_coleta'      => $data['tipo_coleta'] ?? '',
            'prioridade'       => $data['prioridade'],
            'status'           => 'AGUARDANDO_COLETA',
        ]);

        return redirect()
            ->route('chamados.index')
            ->with('success', "Chamado aberto! Protocolo: {$protocolo}");
    }

    
    public function updateStatus(Request $request, Chamado $chamado)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['AGUARDANDO_COLETA','COLETANDO','FINALIZADO'])],
        ]);

        
        $allowed = [
            'AGUARDANDO_COLETA' => ['COLETANDO','FINALIZADO'],
            'COLETANDO'         => ['FINALIZADO','AGUARDANDO_COLETA'],
            'FINALIZADO'        => [], 
        ];

        $from = $chamado->status;
        $to   = $data['status'];

        if (!isset($allowed[$from]) || !in_array($to, $allowed[$from], true)) {
            return back()->withErrors(['status' => 'Transição de status não permitida.']);
        }

        
        if ($to === 'COLETANDO' && is_null($chamado->inicio_coleta_at)) {
            $chamado->inicio_coleta_at = now();
        }
        if ($to === 'FINALIZADO') {
            $chamado->fim_coleta_at = now();
        }

        $chamado->status = $to;
        $chamado->save();

        return back()->with('success', "Status do protocolo {$chamado->protocolo} alterado para {$to}.");
    }
}
