<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpDuvidaTil extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'titulo' => 'string',
        'pergunta' => '?string',
        'resposta' => '?string',
        'palavras_chave' => '?string',
        'ativo' => '?int',
    ];

    //--------------------------------------------------------------------

}
