<?php

include_once APPPATH . 'entities/Entity.php';

class KanbanColuna extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_quadro' => 'int',
        'nome' => 'string',
        'cor' => '?string',
    ];

    //--------------------------------------------------------------------

}
