<?php

include_once APPPATH . 'entities/Entity.php';

class CompetenciaSugestao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'tipo' => 'int',
    ];

    //--------------------------------------------------------------------

}
