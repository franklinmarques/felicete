<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpTelefoneUtilCategoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'id_estado' => '?int',
        'id_cidade' => '?int',
        'ddd' => '?int',
    ];

    //--------------------------------------------------------------------

}
