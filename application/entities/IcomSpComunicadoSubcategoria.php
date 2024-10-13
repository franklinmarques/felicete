<?php

include_once APPPATH . 'entities/Entity.php';

class IcomSpComunicadoSubcategoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_categoria' => 'int',
        'nome' => 'string',
    ];

    //--------------------------------------------------------------------

}
