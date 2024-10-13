<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpComunicadoCategoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
