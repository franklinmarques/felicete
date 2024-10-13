<?php

include_once APPPATH . 'entities/Entity.php';

class IcomEvento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocado' => 'int',
        'id_old' => '?int',
        'tipo_entrada' => 'string',
        'entrada_automatica' => '?int',
        'data_entrada' => 'date',
        'hora_entrada' => '?time',
        'horario_especial_entrada' => '?time',
        'desconto_folha_entrada' => '?time',
        'saldo_horas_entrada' => '?time',
        'tipo_saida' => '?string',
        'saida_automatica' => '?int',
        'data_saida' => '?date',
        'hora_saida' => '?time',
        'horario_especial_saida' => '?time',
        'desconto_folha_saida' => '?time',
        'saldo_horas_saida' => '?time',
        'horas_diarias' => '?time',
        'minutos_folga' => '?time',
        'acrescimo_folha' => '?time',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
