<?php

include_once APPPATH . 'entities/Entity.php';

class Deficiencia extends Entity
{
    protected $casts = [
        'id' => 'int',
        'tipo' => 'string',
    ];

    //--------------------------------------------------------------------

}
