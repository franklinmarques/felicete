<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpLembrete extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'data' => 'date',
        'titulo' => 'string',
        'tipo' => 'string',
        'conteudo_texto' => '?string',
        'arquivo_video' => '?string',
        'palavras_chave' => '?string',
        'ativo' => '?int',
    ];

    //--------------------------------------------------------------------

}
