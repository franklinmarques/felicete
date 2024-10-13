<?php

include_once APPPATH . 'entities/Entity.php';

class EadCategoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
