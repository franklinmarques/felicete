<?php

include_once APPPATH . 'entities/Entity.php';

class CompraOrcamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_requisicao' => '?int',
        'data' => 'date',
        'tipo' => 'int',
        'id_subtipo' => '?int',
    ];

    //--------------------------------------------------------------------

}
