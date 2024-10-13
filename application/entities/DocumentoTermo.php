<?php

include_once APPPATH . 'entities/Entity.php';

class DocumentoTermo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'int',
        'arquivo' => 'string',
    ];

    //--------------------------------------------------------------------

}
