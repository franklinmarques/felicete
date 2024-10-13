<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityOrcamentoEmpresa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_orcamento' => 'int',
        'id_fornecedor' => 'int',
        'empresa_contratada' => 'int',
        'preco' => '?decimal',
        'frete' => '?decimal',
        'desconto' => '?decimal',
        'prazo_entrega' => '?date',
        'validade_proposta' => '?date',
        'contato' => '?string',
        'telefone' => '?string',
        'email' => '?string',
        'status' => '?string',
        'iq' => '?int',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
