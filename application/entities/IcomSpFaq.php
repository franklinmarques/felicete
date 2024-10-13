<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpFaq extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_cliente' => 'int',
        'data' => 'date',
        'formato' => '?int',
        'titulo' => 'string',
        'pergunta' => '?string',
        'resposta' => '?string',
        'arquivo_video' => '?string',
        'palavras_chave' => '?string',
        'ativo' => '?int',
    ];

    //--------------------------------------------------------------------

}
