<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpLigacaoSac extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'nome_empresa' => 'string',
        'protocolo' => 'string',
        'telefone' => '?string',
        'atendimento' => 'string',
        'tipo_servico' => 'string',
        'possui_interesse' => '?int',
    ];

    //--------------------------------------------------------------------

}
