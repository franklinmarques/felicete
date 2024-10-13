<?php

include_once APPPATH . 'entities/Entity.php';

class CdAlocado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_vinculado' => '?int',
        'cuidador' => '?string',
        'escola' => '?string',
        'municipio' => '?string',
        'supervisor' => '?string',
        'turno' => '?string',
        'dia_inicial' => '?int',
        'dia_limite' => '?int',
        'remanejado' => '?int',
    ];

    //--------------------------------------------------------------------

}
