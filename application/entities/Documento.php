<?php

include_once APPPATH . 'entities/Entity.php';

class Documento extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_tipo' => '?int',
        'id_colaborador' => '?int',
        'data_cadastro' => 'datetime',
        'descricao' => 'string',
        'arquivo' => '?string',
        'observacoes' => '?string',
    ];

    //--------------------------------------------------------------------

}
