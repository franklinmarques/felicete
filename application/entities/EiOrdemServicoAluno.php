<?php

include_once APPPATH . 'entities/Entity.php';

class EiOrdemServicoAluno extends Entity
{
    protected $casts = [
        'id' => 'int',
        'id_os_escola' => 'int',
        'id_aluno' => 'int',
        'id_aluno_curso' => 'int',
        'data_inicio' => '?date',
        'data_termino' => '?date',
        'modulo' => '?string',
        'nota' => '?float',
    ];

    //--------------------------------------------------------------------

}
