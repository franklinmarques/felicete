<?php

include_once APPPATH . 'entities/Entity.php';

class StDetalheEvento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'codigo' => 'string',
        'nome' => 'string',
        'id_empresa' => 'int',
    ];

    //--------------------------------------------------------------------

}
