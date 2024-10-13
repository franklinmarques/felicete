<?php

include_once APPPATH . 'entities/Entity.php';

class KanbanQuadro extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
