<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpTelefoneUtilServico extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cliente' => 'int',
        'nome' => 'string',
        'telefone_1' => '?string',
        'telefone_2' => '?string',
        'url' => '?string',
        'observacoes' => '?string',
        'campo_extra' => '?string',
    ];

    //--------------------------------------------------------------------

}
