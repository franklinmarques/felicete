<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpTelefoneUtil extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cliente' => 'int',
        'id_servico' => 'int',
        'descricao' => 'string',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
