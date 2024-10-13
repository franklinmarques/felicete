<?php

include_once APPPATH . 'entities/Entity.php';

class RecrutamentoDocumentacao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'tipo' => 'string',
        'arquivo' => 'string',
    ];

    //--------------------------------------------------------------------

}
