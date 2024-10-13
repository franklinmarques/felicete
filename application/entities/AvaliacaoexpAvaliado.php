<?php

include_once APPPATH . 'entities/Entity.php';

class AvaliacaoexpAvaliado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_modelo' => 'int',
        'id_avaliado' => 'int',
        'id_supervisor' => '?int',
        'data_atividades' => 'datetime',
        'nota_corte' => 'int',
        'observacoes' => '?string',
        'id_avaliacao' => '?int',
    ];

    //--------------------------------------------------------------------

}
