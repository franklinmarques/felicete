<?php

include_once APPPATH . 'entities/Entity.php';

class EmtuApontamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'date',
        'horario_entrada' => '?datetime',
        'horario_intervalo' => '?datetime',
        'horario_retorno' => '?datetime',
        'horario_saida' => '?datetime',
        'qtde_dias' => '?int',
        'hora_atraso' => '?time',
        'hora_extra' => '?time',
        'desconto_folha' => '?time',
        'saldo_banco_horas' => '?time',
        'hora_glosa' => '?time',
        'observacoes' => '?string',
        'status' => 'string',
        'id_alocado_bck' => '?int',
    ];

    //--------------------------------------------------------------------

}
