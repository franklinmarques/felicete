<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpEad extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'titulo' => 'string',
        'descricao' => '?string',
        'tipo_arquivo' => 'string',
        'arquivo_pdf' => '?string',
        'arquivo_video' => '?string',
    ];

    //--------------------------------------------------------------------

}
