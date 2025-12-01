<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;


class Chamado extends Model
{
    use HasFactory;


    protected $fillable = [
        'protocolo',
        'solicitante_id',
        'prontuario',
        'solicitante_nome',
        'leito_unidade',
        'tipo_coleta',
        'prioridade',
        'status',
        'inicio_coleta_at',
        'fim_coleta_at',
        'fechado_em',
        'usuario_coletor_id',
        'usuario_enfermeiro_id',
    ];

    
    protected $casts = [
        'inicio_coleta_at' => 'datetime',
        'fim_coleta_at'    => 'datetime',
        'fechado_em'       => 'datetime',
    ];
    

public function scopeFiltroRelatorio($query, array $f)
{
    return $query
        ->when($f['status'] ?? null, function ($q, $v) {
            $q->where('status', $v);
        })
        ->when($f['prioridade'] ?? null, function ($q, $v) {
            $q->where('prioridade', $v);
        })
        ->when($f['setor'] ?? null, function ($q, $v) {
            $q->where('leito_unidade', 'like', "%{$v}%");
        })
        ->when($f['protocolo'] ?? null, function ($q, $v) {
            $q->where('protocolo', 'like', "%{$v}%");
        })
        ->when($f['solicitante_nome'] ?? null, function ($q, $v) {
            $q->where('solicitante_nome', 'like', "%{$v}%");
        })
        ->when($f['data_inicio_de'] ?? null, function ($q, $v) {
            $q->whereDate('inicio_coleta_at', '>=', $v);
        })
        ->when($f['data_inicio_ate'] ?? null, function ($q, $v) {
            $q->whereDate('inicio_coleta_at', '<=', $v);
        });
}

}