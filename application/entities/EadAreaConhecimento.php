<?php

include_once APPPATH . 'entities/Entity.php';

class EadAreaConhecimento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
