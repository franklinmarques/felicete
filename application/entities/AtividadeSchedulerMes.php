<?php

include_once APPPATH . 'entities/Entity.php';

class AtividadeSchedulerMes extends Entity
{
    protected $casts = [
        'id_atividade_scheduler' => 'int',
        'janeiro' => '?int',
        'fevereiro' => '?int',
        'marco' => '?int',
        'abril' => '?int',
        'maio' => '?int',
        'junho' => '?int',
        'julho' => '?int',
        'agosto' => '?int',
        'setembro' => '?int',
        'outubro' => '?int',
        'novembro' => '?int',
        'dezembro' => '?int',
    ];

    //--------------------------------------------------------------------

}
