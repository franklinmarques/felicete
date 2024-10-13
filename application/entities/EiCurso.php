<?php

include_once APPPATH . 'entities/Entity.php';

class EiCurso extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_diretoria' => 'int',
        'nome' => 'string',
        'qtde_semestres' => '?int',
    ];

    //--------------------------------------------------------------------

}
