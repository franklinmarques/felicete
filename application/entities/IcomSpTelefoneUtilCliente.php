<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpTelefoneUtilCliente extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_categoria' => 'int',
        'nome' => 'string',
        'id_estado' => '?int',
        'id_cidade' => '?int',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
