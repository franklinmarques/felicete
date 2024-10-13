<?php

include_once APPPATH . 'entities/Entity.php';

class DocumentoTipo extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_cadastro' => 'datetime',
        'descricao' => 'string',
        'categoria' => '?int',
    ];

    //--------------------------------------------------------------------

}
