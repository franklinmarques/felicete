<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseSwotEstrategia extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_consolidacao' => 'int',
        'estrategia' => 'string',
    ];

    //--------------------------------------------------------------------

}
