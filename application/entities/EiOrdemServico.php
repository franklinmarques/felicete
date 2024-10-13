<?php

include_once APPPATH . 'entities/Entity.php';

class EiOrdemServico extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_contrato' => 'int',
        'nome' => 'string',
        'numero_empenho' => '?string',
        'ano' => 'int',
        'semestre' => 'int',
        'escolas_nao_cadastradas' => '?string',
    ];

    //--------------------------------------------------------------------

}
