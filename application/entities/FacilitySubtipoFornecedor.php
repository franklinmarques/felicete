<?php

include_once APPPATH . 'entities/Entity.php';

class FacilitySubtipoFornecedor extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
