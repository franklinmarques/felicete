<?php

include_once APPPATH . 'entities/Entity.php';

class FacilityContaDespesa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_item' => 'int',
        'nome' => 'string',
        'valor' => 'float',
        'data_vencimento' => 'date',
        'mes' => 'int',
        'ano' => 'int',
    ];

    //--------------------------------------------------------------------

}
