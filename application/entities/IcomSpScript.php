<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpScript extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_tipo' => 'int',
        'data' => 'date',
        'formato' => '?int',
        'titulo' => 'string',
        'conteudo' => '?string',
        'arquivo_video' => '?string',
        'arquivo_pdf' => '?string',
        'palavras_chave' => '?string',
        'ativo' => '?int',
    ];

    //--------------------------------------------------------------------

}
