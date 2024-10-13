<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityAndar extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_unidade' => 'int',
        'andar' => 'string',
    ];

    //--------------------------------------------------------------------

}
