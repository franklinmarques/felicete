<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSessaoLibras extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_produto' => 'int',
        'id_cliente' => 'int',
        'codigo_contrato' => '?int',
        'data_evento' => 'date',
        'id_recursao' => '?int',
        'tipo_recursao' => '?int',
        'data_inicio_recursao' => '?date',
        'data_termino_recursao' => '?date',
        'semanas_recursao' => '?string',
        'qtde_recursoes' => '?int',
        'horario_inicio' => 'time',
        'horario_termino' => 'time',
        'qtde_horas' => 'float',
        'titulo_evento' => '?string',
        'local_evento' => '?string',
        'requisitante_evento' => '?string',
        'valor_faturamento' => '?float',
        'valor_desconto' => '?float',
        'custo_operacional' => '?float',
        'custo_impostos' => '?float',
        'id_depto_prestador_servico' => 'int',
        'id_profissional_alocado' => '?int',
        'valor_faturamento_profissional' => '?float',
        'valor_pagamento_profissional' => '?float',
        'status' => '?int',
        'data_criacao' => '?date',
        'data_cancelamento' => '?date',
        'hora_cancelamento' => '?time',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
