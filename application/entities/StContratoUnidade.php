<?php

include_once APPPATH . 'entities/Entity.php';

class StContratoUnidade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_contrato' => 'int',
        'setor' => 'string',
    ];

    //--------------------------------------------------------------------

}
