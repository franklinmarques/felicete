<?php

include_once APPPATH . 'entities/Entity.php';

class EmpresaArea extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_departamento' => '?int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
