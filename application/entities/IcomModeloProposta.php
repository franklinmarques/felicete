<?php

include_once APPPATH . 'entities/Entity.php';

class IcomModeloProposta extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_produto' => 'int',
        'nome' => 'string',
        'descricao_abertura' => '?string',
        'descricao_objeto' => '?string',
        'descricao_complemento' => '?string',
        'descricao_condicoes_pagamento' => '?string',
    ];

    //--------------------------------------------------------------------

}
