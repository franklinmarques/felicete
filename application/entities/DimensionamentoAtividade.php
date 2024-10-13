<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoAtividade extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_processo' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
