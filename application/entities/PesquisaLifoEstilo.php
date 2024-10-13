<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaLifoEstilo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'indice_resposta' => 'int',
        'estilo_personalidade_majoritario' => '?string',
        'estilo_personalidade_secundario' => '?string',
    ];

    //--------------------------------------------------------------------

}
