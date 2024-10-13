<?php

include_once APPPATH . 'entities/Entity.php';

class CdApontamento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'date',
        'data_afastamento' => '?date',
        'id_cuidador_sub' => '?int',
        'status' => 'string',
        'qtde_dias' => '?int',
        'apontamento_asc' => '?time',
        'apontamento_desc' => '?time',
        'saldo' => '?int',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
