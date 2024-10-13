<?php

include_once APPPATH . 'entities/Entity.php';

class CompetenciaDimensao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'id_modelo' => 'int',
    ];

    //--------------------------------------------------------------------

}
