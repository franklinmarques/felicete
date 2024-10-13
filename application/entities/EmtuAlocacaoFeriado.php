<?php

include_once APPPATH . 'entities/Entity.php';

class EmtuAlocacaoFeriado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'data' => 'date',
        'status' => 'string',
        'qtde_novos_processos' => '?int',
        'qtde_analistas' => '?int',
        'qtde_processos_tratados_dia' => '?int',
        'qtde_pagamentos' => '?int',
    ];

    //--------------------------------------------------------------------

}
