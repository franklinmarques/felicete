<?php

include_once APPPATH . 'entities/Entity.php';

class EmpresaFuncao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cargo' => 'int',
        'nome' => 'string',
        'ocupacao_cbo' => '?int',
    ];

    //--------------------------------------------------------------------

}
