<?php

include_once APPPATH . 'entities/Entity.php';

class CdConsumo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_frequencia' => 'int',
        'id_insumo' => 'int',
        'qtde' => 'int',
    ];

    //--------------------------------------------------------------------

}
