<?php

include_once APPPATH . 'entities/Entity.php';

class CdMatriculado extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_aluno' => '?int',
        'aluno' => 'string',
        'escola' => 'string',
        'supervisor' => 'string',
        'hipotese_diagnostica' => 'string',
        'turno' => 'string',
        'status' => 'string',
        'dia_inicial' => '?int',
        'dia_limite' => '?int',
    ];

    //--------------------------------------------------------------------

}
