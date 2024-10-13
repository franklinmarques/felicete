<?php

include_once APPPATH . 'entities/Entity.php';

class FacilitySala extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_andar' => 'int',
        'sala' => 'string',
    ];

    //--------------------------------------------------------------------

}
