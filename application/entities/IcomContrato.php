<?php

include_once APPPATH . 'entities/Entity.php';

class IcomContrato extends Entity
{
    protected $casts = [
        'codigo' => 'int',
        'id_empresa' => 'int',
        'codigo_proposta' => 'int',
        'tipo_contrato' => 'string',
        'centro_custo' => '?string',
        'condicoes_pagamento' => '?string',
        'data_vencimento' => 'date',
        'status_ativo' => 'int',
        'arquivo' => '?string',
    ];

    //--------------------------------------------------------------------

}
