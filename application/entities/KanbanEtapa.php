<?php

include_once APPPATH . 'entities/Entity.php';

class KanbanEtapa extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_atividade' => 'int',
        'id_etapa' => 'int',
        'status' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => '?datetime',
    ];

    //--------------------------------------------------------------------

}
