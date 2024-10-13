<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpComunicado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_subcategoria' => 'int',
        'numero' => 'string',
        'data' => 'date',
        'tipo' => '?int',
        'titulo' => 'string',
        'conteudo' => '?string',
        'arquivo' => '?string',
        'palavras_chave' => '?string',
        'ativo' => '?int',
    ];

    //--------------------------------------------------------------------

}
