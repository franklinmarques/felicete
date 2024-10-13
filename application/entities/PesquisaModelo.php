<?php

include_once APPPATH . 'entities/Entity.php';

class PesquisaModelo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
        'observacoes' => '?string',
        'instrucoes' => '?string',
        'exclusao_bloqueada' => 'int',
    ];

    //--------------------------------------------------------------------

}
