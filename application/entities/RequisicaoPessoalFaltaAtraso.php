<?php

include_once APPPATH . 'entities/Entity.php';

class RequisicaoPessoalFaltaAtraso extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_depto' => 'int',
        'ano' => 'int',
        'mes' => 'int',
        'total_faltas' => 'int',
        'total_atrasos' => 'int',
        'tempo_total_atraso' => '?time',
    ];

    //--------------------------------------------------------------------

}
