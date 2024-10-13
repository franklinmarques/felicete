<?php

include_once APPPATH . 'entities/Entity.php';

class EmpresaDepartamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
