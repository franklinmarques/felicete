<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoJob extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_plano_trabalho' => 'int',
        'nome' => 'string',
        'data_inicio' => 'date',
        'data_termino' => 'date',
        'horario_inicio' => '?time',
        'horario_termino' => '?time',
        'plano_diario' => 'int',
        'status' => 'string',
    ];

    //--------------------------------------------------------------------

}
