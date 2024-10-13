<?php

include_once APPPATH . 'entities/Entity.php';

class EiBancoHoraSupervisao extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'depto' => 'string',
        'id_diretoria' => 'int',
        'diretoria' => 'string',
        'id_supervisor' => 'int',
        'supervisor' => 'string',
        'municipio' => 'string',
        'coordenador' => 'string',
        'ano' => 'int',
        'semestre' => 'int',
    ];

    //--------------------------------------------------------------------

}
