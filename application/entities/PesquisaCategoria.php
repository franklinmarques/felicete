<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaCategoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'categoria' => 'string',
    ];

    //--------------------------------------------------------------------

}
