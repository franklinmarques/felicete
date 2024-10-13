<?php

include_once APPPATH . 'entities/Entity.php';

class IcomProposta extends Entity
{
    protected $casts = [
        'codigo' => 'int',
        'id_cliente' => 'int',
        'id_setor' => 'int',
        'codigo_alfa' => '?string',
        'descricao' => 'string',
        'tipo' => '?string',
        'id_produto' => '?int',
        'id_modelo_proposta' => '?int',
        'descricao_abertura' => '?string',
        'descricao_objeto' => '?string',
        'descricao_complemento' => '?string',
        'descricao_condicoes_pagamento' => '?string',
        'quantidade_horas' => '?float',
        'data_evento' => '?date',
        'local_evento' => '?string',
        'data_entrega' => 'date',
        'probabilidade_fechamento' => '?int',
        'valor' => 'float',
        'status' => 'string',
        'custo_produto_servico' => '?float',
        'custo_administrativo' => '?float',
        'impostos' => '?float',
        'margem_liquida' => '?float',
        'margem_liquida_percentual' => '?int',
        'detalhes' => '?string',
        'arquivo' => '?string',
    ];

    //--------------------------------------------------------------------

}
