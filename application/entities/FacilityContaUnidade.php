<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityContaUnidade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_conta_empresa' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
