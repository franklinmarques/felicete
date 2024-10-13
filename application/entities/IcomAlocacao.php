<?php

include_once APPPATH . 'entities/Entity.php';

class IcomAlocacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_depto' => 'int',
        'id_area' => 'int',
        'id_setor' => 'int',
        'mes' => 'int',
        'ano' => 'int',
        'data_aprovacao_pagto' => '?datetime',
        'id_usuario_aprovador_pagto' => '?string',
    ];

    //--------------------------------------------------------------------

}
