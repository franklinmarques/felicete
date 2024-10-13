<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityVistoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_item' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
