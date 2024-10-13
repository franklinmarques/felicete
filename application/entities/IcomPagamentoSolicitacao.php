<?php

include_once APPPATH . 'entities/Entity.php';

class IcomPagamentoSolicitacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_profissional_alocado' => 'int',
        'nota_fiscal' => 'string',
        'mes_referencia' => 'int',
        'ano_referencia' => 'int',
        'nome_solicitante' => '?string',
        'cnpj' => '?string',
        'centro_custo' => '?string',
        'id_depto_prestador' => '?int',
        'tipo_pagamento' => '?strng',
        'total_sessoes' => '?int',
        'total_horas' => '?float',
        'valor_total' => 'float',
        'data_validacao' => '?date',
        'assinatura_validador' => '?string',
        'data_emissao' => '?datetime',
        'assinatura' => '?string',
    ];

    //--------------------------------------------------------------------

}
