<?php

include_once APPPATH . 'entities/Entity.php';

class StContratoReajuste extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_contrato' => 'int',
        'data_reajuste' => 'date',
        'valor_indice' => 'float',
    ];

    //--------------------------------------------------------------------

}
