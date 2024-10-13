<?php

include_once APPPATH . 'entities/Entity.php';

class EiMapaUnidade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_supervisao' => '?int',
        'id_escola' => '?int',
        'escola' => 'string',
        'municipio' => 'string',
    ];

    //--------------------------------------------------------------------

}
