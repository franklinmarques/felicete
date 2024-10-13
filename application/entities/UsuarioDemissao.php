<?php

include_once APPPATH . 'entities/Entity.php';

class UsuarioDemissao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_empresa' => 'int',
        'data_demissao' => 'date',
        'motivo_demissao' => 'int',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
