<?php

include_once APPPATH . 'entities/Entity.php';

class DimensionamentoPlanoTrabalho extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'data_inicio' => 'date',
        'data_termino' => 'date',
        'plano_diario' => 'int',
        'status' => 'string',
    ];

    //--------------------------------------------------------------------

}
