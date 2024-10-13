<?php

include_once APPPATH . 'entities/Entity.php';

class EmpresaCargo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'familia_cbo' => '?int',
    ];

    //--------------------------------------------------------------------

}
