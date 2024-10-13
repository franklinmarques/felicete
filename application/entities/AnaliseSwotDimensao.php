<?php

include_once APPPATH . 'entities/Entity.php';

class AnaliseSwotDimensao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_analise' => 'int',
        'tipo_ambiente' => 'string',
        'avaliacao' => 'string',
    ];

    //--------------------------------------------------------------------

}
