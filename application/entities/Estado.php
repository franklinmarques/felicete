<?php

include_once APPPATH . 'entities/Entity.php';

class Estado extends Entity
{
    protected $casts = [
        'cod_uf' => 'int',
        'estado' => 'string',
        'uf' => 'string',
        'cod_capital' => '?int',
    ];

    //--------------------------------------------------------------------

}
