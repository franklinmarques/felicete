<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityContaItem extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_unidade' => 'int',
        'nome' => 'string',
        'medidor' => 'string',
        'endereco' => 'string',
    ];

    //--------------------------------------------------------------------

}
