<?php

include_once APPPATH . 'entities/Entity.php';

class CdDiretoria extends Entity
{
    protected $casts = [
        'id' => 'int',
        'nome' => 'string',
        'alias' => '?string',
        'id_empresa' => 'int',
        'depto' => 'string',
        'municipio' => 'string',
        'contrato' => 'string',
        'id_coordenador' => '?int',
    ];

    //--------------------------------------------------------------------

}
