<?php

include_once APPPATH . 'entities/Entity.php';

class GestaoPessoalExamePeriodico extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_depto' => 'int',
        'ano' => 'int',
        'mes' => 'int',
        'total_colaboradores' => 'int',
    ];

    //--------------------------------------------------------------------

}
