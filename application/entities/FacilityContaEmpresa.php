<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityContaEmpresa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
