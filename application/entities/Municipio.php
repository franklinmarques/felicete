<?php

include_once APPPATH . 'entities/Entity.php';

class Municipio extends Entity
{
    protected $casts = [
        'cod_mun' => 'int',
        'cod_uf' => 'int',
        'municipio' => 'string',
    ];

    //--------------------------------------------------------------------

}
